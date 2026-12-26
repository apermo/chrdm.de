<?php
/**
 * Plugin Name: SMTP Mailer
 * Description: Sends all outgoing mail through authenticated SMTP configured in .env.
 */

namespace Apermo\SmtpMailer;

use PHPMailer\PHPMailer\PHPMailer;

add_action( 'phpmailer_init', __NAMESPACE__ . '\\configure' );

/**
 * Switches PHPMailer to authenticated SMTP when credentials are configured.
 *
 * The domain's mailboxes live at iCloud, so only iCloud's servers pass SPF and
 * DKIM for it; mail() from the hosting server is rejected by Gmail (550 5.7.26).
 * iCloud refuses a From address the account does not own, so From and the
 * envelope sender are forced to SMTP_FROM. An original sender that differs
 * (e.g. a form copying a visitor's address) is kept as Reply-To so answers
 * still reach the right person.
 *
 * @param PHPMailer $phpmailer The mailer instance about to send.
 */
function configure( PHPMailer $phpmailer ): void {
	if ( ! \defined( 'SMTP_HOST' ) || ! \defined( 'SMTP_USER' ) || ! \defined( 'SMTP_PASSWORD' ) ) {
		return;
	}

	// PHPMailer's public API uses PascalCase properties.
	// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
	$phpmailer->isSMTP();
	$phpmailer->Host       = \SMTP_HOST;
	$phpmailer->Port       = \defined( 'SMTP_PORT' ) ? (int) \SMTP_PORT : 587;
	$phpmailer->SMTPSecure = $phpmailer->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
	$phpmailer->SMTPAuth   = true;
	$phpmailer->Username   = \SMTP_USER;
	$phpmailer->Password   = \SMTP_PASSWORD;

	$from          = \defined( 'SMTP_FROM' ) && \SMTP_FROM ? \SMTP_FROM : \SMTP_USER;
	$original_from = $phpmailer->From;

	// WordPress's default wordpress@<domain> sender has no mailbox, so it is never worth replying to.
	$is_default_from = \str_starts_with( \strtolower( $original_from ), 'wordpress@' );

	if ( ! $is_default_from && \strcasecmp( $original_from, $from ) !== 0 && $phpmailer->getReplyToAddresses() === [] ) {
		$phpmailer->addReplyTo( $original_from, $phpmailer->FromName );
	}

	$phpmailer->setFrom( $from, $phpmailer->FromName );
	// phpcs:enable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
}
