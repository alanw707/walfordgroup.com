#!/usr/bin/env bash
set -euo pipefail

usage() {
	printf 'Usage: HOSTINGER_BACKUP_CONFIRMED=yes [SSH_PORT=65002] [RECAPTCHA_SITE_KEY=...] [RECAPTCHA_SECRET_KEY=...] %s user@host [remote_wp_root]\n' "$0" >&2
	printf 'Default remote_wp_root: domains/walfordgroup.com/public_html\n' >&2
}

if [[ $# -lt 1 || $# -gt 2 ]]; then
	usage
	exit 64
fi

if [[ "${HOSTINGER_BACKUP_CONFIRMED:-}" != "yes" ]]; then
	printf 'Refusing to deploy until Hostinger file/database backups are confirmed.\n' >&2
	printf 'Run again with HOSTINGER_BACKUP_CONFIRMED=yes after creating/confirming the backup.\n' >&2
	exit 65
fi

ssh_target="$1"
remote_root="${2:-domains/walfordgroup.com/public_html}"
ssh_port="${SSH_PORT:-22}"
repo_root="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
theme_src="$repo_root/wordpress/wp-content/themes/walfordgroup"
remote_theme_path="${remote_root%/}/wp-content/themes/walfordgroup"

if [[ ! -d "$theme_src" ]]; then
	printf 'Theme source not found: %s\n' "$theme_src" >&2
	exit 66
fi

ssh_cmd=(ssh -p "$ssh_port" "$ssh_target")
rsync_ssh="ssh -p $ssh_port"

printf 'Checking remote WordPress root: %s\n' "$remote_root"
"${ssh_cmd[@]}" bash -s -- "$remote_root" <<'REMOTE_CHECK'
set -euo pipefail
remote_root="$1"
case "$remote_root" in
	/*) wp_root="$remote_root" ;;
	*) wp_root="$HOME/$remote_root" ;;
esac

test -f "$wp_root/wp-config.php"
test -d "$wp_root/wp-content/themes"
command -v wp >/dev/null
REMOTE_CHECK

printf 'Uploading theme to %s:%s\n' "$ssh_target" "$remote_theme_path"
"${ssh_cmd[@]}" mkdir -p "$remote_theme_path"
rsync -az --delete \
	--exclude '.DS_Store' \
	--exclude '.git' \
	--exclude 'node_modules' \
	-e "$rsync_ssh" \
	"$theme_src/" "$ssh_target:$remote_theme_path/"

printf 'Applying WordPress settings and MVP pages with WP-CLI\n'
"${ssh_cmd[@]}" bash -s -- "$remote_root" "${RECAPTCHA_SITE_KEY:-}" "${RECAPTCHA_SECRET_KEY:-}" <<'REMOTE_DEPLOY'
set -euo pipefail
remote_root="$1"
export RECAPTCHA_SITE_KEY="${2:-}"
export RECAPTCHA_SECRET_KEY="${3:-}"
case "$remote_root" in
	/*) wp_root="$remote_root" ;;
	*) wp_root="$HOME/$remote_root" ;;
esac

cd "$wp_root"
tmp_dir="$(mktemp -d)"
trap 'rm -rf "$tmp_dir"' EXIT

cat > "$tmp_dir/home.html" <<'CONTENT'
CONTENT

cat > "$tmp_dir/services.html" <<'CONTENT'
<!-- wp:pattern {"slug":"walfordgroup/services"} /-->
<!-- wp:pattern {"slug":"walfordgroup/dayclub-pool"} /-->
<!-- wp:pattern {"slug":"walfordgroup/process"} /-->
CONTENT

cat > "$tmp_dir/about.html" <<'CONTENT'
<!-- wp:paragraph {"className":"wg-lede"} --><p class="wg-lede">Walford Group is a premium VIP, entertainment, and corporate event hosting brand focused on access, atmosphere, and seamless guest care.</p><!-- /wp:paragraph -->
<!-- wp:paragraph --><p>The brand serves clients who want the details handled and the experience elevated &mdash; from nightlife hosting and client entertainment to private celebrations and bespoke venue moments.</p><!-- /wp:paragraph -->
<!-- wp:pattern {"slug":"walfordgroup/process"} /-->
CONTENT

cat > "$tmp_dir/contact.html" <<'CONTENT'
CONTENT

upsert_page() {
	local slug="$1"
	local title="$2"
	local content_file="$3"
	local prefix
	local id

	prefix="$(wp db prefix)"
	id="$(wp db query "SELECT ID FROM ${prefix}posts WHERE post_type='page' AND post_name='${slug}' ORDER BY ID LIMIT 1;" --skip-column-names | tr -d '\r' || true)"

	if [[ -n "$id" ]]; then
		wp post update "$id" "$content_file" --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" >/dev/null
	else
		id="$(wp post create "$content_file" --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --porcelain)"
	fi

	printf '%s\n' "$id"
}

wp theme activate walfordgroup

home_id="$(upsert_page home Home "$tmp_dir/home.html")"
upsert_page services Services "$tmp_dir/services.html" >/dev/null
upsert_page about About "$tmp_dir/about.html" >/dev/null
upsert_page contact Contact "$tmp_dir/contact.html" >/dev/null

if ! wp plugin is-installed wpforms-lite >/dev/null 2>&1; then
	wp plugin install wpforms-lite >/dev/null
fi
wp plugin activate wpforms-lite >/dev/null

cat > "$tmp_dir/setup-wpforms.php" <<'PHP'
<?php
$title = 'Event Inquiry';
$posts = get_posts(
	array(
		'post_type'      => 'wpforms',
		'post_status'    => 'any',
		'title'          => $title,
		'numberposts'    => 1,
	)
);

$data = array(
	'fields'   => array(
		'1' => array( 'id' => '1', 'type' => 'name', 'format' => 'first-last', 'label' => 'Name', 'required' => '1', 'size' => 'medium' ),
		'2' => array( 'id' => '2', 'type' => 'email', 'label' => 'Email', 'required' => '1', 'size' => 'medium' ),
		'3' => array( 'id' => '3', 'type' => 'text', 'label' => 'Phone', 'required' => '', 'size' => 'medium' ),
		'4' => array(
			'id'       => '4',
			'type'     => 'select',
			'label'    => 'Inquiry Type',
			'required' => '1',
			'size'     => 'medium',
			'choices'  => array(
				'1' => array( 'label' => 'VIP Nightlife Hosting' ),
				'2' => array( 'label' => 'Dayclub / Pool Party' ),
				'3' => array( 'label' => 'Corporate Event' ),
				'4' => array( 'label' => 'Private Event' ),
				'5' => array( 'label' => 'Brand / Client Activation' ),
				'6' => array( 'label' => 'Other' ),
			),
		),
		'5' => array( 'id' => '5', 'type' => 'text', 'label' => 'Event Date', 'required' => '', 'size' => 'medium', 'placeholder' => 'MM/DD/YYYY or preferred timing' ),
		'6' => array( 'id' => '6', 'type' => 'number', 'label' => 'Guest Count', 'required' => '', 'size' => 'medium' ),
		'7' => array(
			'id'       => '7',
			'type'     => 'select',
			'label'    => 'Budget Range',
			'required' => '',
			'size'     => 'medium',
			'choices'  => array(
				'1' => array( 'label' => 'Not sure yet' ),
				'2' => array( 'label' => 'Under $5,000' ),
				'3' => array( 'label' => '$5,000 - $10,000' ),
				'4' => array( 'label' => '$10,000 - $25,000' ),
				'5' => array( 'label' => '$25,000+' ),
			),
		),
		'8' => array( 'id' => '8', 'type' => 'textarea', 'label' => 'Message / Event Details', 'required' => '1', 'size' => 'medium', 'placeholder' => 'Tell us about the occasion, venue preference, guest experience, and any must-have details.' ),
		'9' => array( 'id' => '9', 'type' => 'gdpr-checkbox', 'label' => 'Consent', 'required' => '1', 'choices' => array( '1' => array( 'label' => 'I agree to be contacted about my inquiry.' ) ) ),
	),
	'field_id' => 10,
	'settings' => array(
		'form_title'              => $title,
		'form_desc'               => '',
		'submit_text'             => 'Send Inquiry',
		'submit_text_processing'  => 'Sending...',
		'antispam_v3'             => '1',
		'recaptcha'               => '1',
		'notification_enable'     => '1',
		'notifications'           => array(
			'1' => array(
				'email'          => 'sandra@walfordgroup.com',
				'subject'        => 'New Walford Group Event Inquiry',
				'sender_name'    => 'Walford Group Website',
				'sender_address' => '{admin_email}',
				'replyto'        => '{field_id="2"}',
				'message'        => '{all_fields}',
			),
		),
		'confirmations'           => array(
			'1' => array(
				'type'           => 'message',
				'message'        => 'Thanks — your inquiry has been received. Walford Group will follow up shortly.',
				'message_scroll' => '1',
			),
		),
		'ajax_submit'             => '1',
	),
	'meta'     => array( 'template' => 'walfordgroup-event-inquiry' ),
);

if ( $posts ) {
	$form_id = (int) $posts[0]->ID;
	$data['id'] = (string) $form_id;
	$data['settings']['form_id'] = (string) $form_id;
	wp_update_post( array( 'ID' => $form_id, 'post_title' => $title, 'post_status' => 'publish', 'post_content' => wpforms_encode( $data ) ) );
} else {
	$form_id = wp_insert_post( array( 'post_type' => 'wpforms', 'post_title' => $title, 'post_status' => 'publish' ) );
	$data['id'] = (string) $form_id;
	$data['settings']['form_id'] = (string) $form_id;
	wp_update_post( array( 'ID' => $form_id, 'post_content' => wpforms_encode( $data ) ) );
}

set_theme_mod( 'walfordgroup_wpforms_id', (string) $form_id );
$settings = (array) get_option( 'wpforms_settings', array() );
$settings['captcha-provider'] = 'recaptcha';
$settings['recaptcha-type'] = 'v2';
if ( getenv( 'RECAPTCHA_SITE_KEY' ) && getenv( 'RECAPTCHA_SECRET_KEY' ) ) {
	$settings['recaptcha-site-key'] = getenv( 'RECAPTCHA_SITE_KEY' );
	$settings['recaptcha-secret-key'] = getenv( 'RECAPTCHA_SECRET_KEY' );
}
update_option( 'wpforms_settings', $settings );
echo "Configured WPForms Event Inquiry form ID: {$form_id}\n";
PHP
wp eval-file "$tmp_dir/setup-wpforms.php"

wp option update show_on_front page >/dev/null
wp option update page_on_front "$home_id" >/dev/null
wp rewrite structure '/%postname%/' --hard >/dev/null
wp rewrite flush --hard >/dev/null

if wp plugin is-active litespeed-cache >/dev/null 2>&1; then
	wp litespeed-purge all >/dev/null 2>&1 || wp cache flush >/dev/null 2>&1 || true
else
	wp cache flush >/dev/null 2>&1 || true
fi

printf '\nTheme:\n'
wp theme status walfordgroup

printf '\nPages:\n'
prefix="$(wp db prefix)"
wp db query "SELECT ID, post_title, post_name, post_status FROM ${prefix}posts WHERE post_type='page' AND post_name IN ('home','services','about','contact') ORDER BY FIELD(post_name,'home','services','about','contact');"

printf '\nWPForms:\n'
wp post list --post_type=wpforms --fields=ID,post_title,post_status --format=table

printf '\nFront page/permalinks:\n'
wp option get show_on_front
wp option get page_on_front
wp option get permalink_structure

printf '\nActive coming-soon related plugins, if any:\n'
wp plugin list --status=active --field=name | grep -Ei 'coming|hostinger|maintenance' || true
REMOTE_DEPLOY

printf 'Deployment script completed. Public Coming Soon mode was not disabled by this script.\n'
