<?php if (!defined('EG')) die('Direct access not allowed!'); ?>
<?php if (!$islogged && IntegrazioninewsletterModel::integrazioneAttiva()) { ?>
	<div class="newsletter_checkbox uk-text-small uk-width-1-1 uk-margin-bottom">
		<div class="uk-flex uk-flex-top">
			<div>
				<?php echo Html_Form::checkbox("newsletter",$values['newsletter'],"Y",null,"newsletter_checkout");?>
			</div>
			<div class="uk-margin-left uk-text-small">
				<label for="newsletter_checkout"><?php echo gtextPlain("Voglio essere iscritto alla newsletter per conoscere le promozioni e le novità del negozio");?></label>
			</div>
		</div>
	</div>

	<?php if (v("attiva_check_tracking_newsletter")) { ?>
		<div class="uk-text-small uk-width-1-1 uk-margin-bottom">
			<div class="uk-flex uk-flex-top">
				<div>
					<?php echo Html_Form::checkbox('tracking',Form::gValue("tracking"),'1','uk-checkbox', "newsletter-tracking");?>
				</div>
				<div class="uk-margin-left uk-text-small">
					<label class="uk-text-small uk-margin-left" for="newsletter-tracking"><?php echo gtext("Acconsento al tracciamento delle aperture delle newsletter e dei clic sui link in esse contenuti, per finalità statistiche e di analisi dell’efficacia delle comunicazioni.");?></label>
				</div>
			</div>
		</div>
	<?php } ?>
<?php } ?>
