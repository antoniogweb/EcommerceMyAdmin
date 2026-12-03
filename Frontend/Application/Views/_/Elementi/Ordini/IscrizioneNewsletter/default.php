<?php if (!defined('EG')) die('Direct access not allowed!'); ?>
<?php if (!$islogged && IntegrazioninewsletterModel::integrazioneAttiva()) { ?>
	<div class="newsletter_checkbox"><?php echo Html_Form::checkbox("newsletter",$values['newsletter'],"Y",null,"newsletter_checkout");?> <label for="newsletter_checkout"><?php echo gtextPlain("Voglio essere iscritto alla newsletter per conoscere le promozioni e le novità del negozio");?></label></div>
	
	<?php if (v("attiva_check_tracking_newsletter")) { ?>
		<div>
			<?php echo Html_Form::checkbox('tracking',$values['tracking'],'1','uk-checkbox', "newsletter-tracking");?> <label for="newsletter-tracking"><?php echo gtext("Acconsento al tracciamento delle aperture delle newsletter e dei clic sui link in esse contenuti, per finalità statistiche e di analisi dell’efficacia delle comunicazioni.");?></label>
		</div>
	<?php } ?>
<?php } ?>
