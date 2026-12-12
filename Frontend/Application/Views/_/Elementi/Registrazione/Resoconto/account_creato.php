<?php if (!defined('EG')) die('Direct access not allowed!'); ?>

<p><?php echo gtextPlain("L'account è stato creato correttamente. Le è stata inviata una mail con le credenziali d'accesso che ha scelto");?>.</p>

<p class="uk-margin-large"><a class="uk-button uk-button-default" href="<?php echo $this->baseUrl."/".Url::routeToUrl("area-riservata");?>"><?php echo gtextPlain("Procedi nell' area riservata");?><span uk-icon="arrow-right"></span></a></p>
