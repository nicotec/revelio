NicotecGeoBundle
=============

#Command

####geo uniquement à partir dans la table sans appel à l api
php app/console app:geo:update --client=schneider --memory

####@deprecated @todo faire une commande special pour la cron avec __dir__ de php
//geo pour les cron
php app/console app:geo:update --client=schneider (--model --memory --debug --reset)

####reset geo qui sont en error
php app/console app:geo:update --client=schneider --reset

####exemple nicotec_geo.yml
```
#nicotec_geo.yml

nicotec_geo:
    db_driver: orm
    manager: ~
    rapport:
      is_send: false #désactive l'email 'nicotec:geo:update', c'est 'app:geo:update' qui gère l'envoie du rapport
      subject: 'Rapport Geo'
      from: 'supportfdm@fdmanagement.fr'
      to: 'nicolas.longuet@fdmanagement.fr'
    model_locations:
        actionnaire:
            class: 'Bo\AdminBundle\Entity\Actionnaire'
            attributes:
                address:
                    name: adresse3
                zipCode:
                    name: codePostal
                locality:
                    name: ville
                countryCode:
                    name: country
#                countryCode:
#                    name: pays
#                    type: collection
#                    options:
#                        class: Bo\AdminBundle\Entity\Pays
#                        name: mnemonic
                updated:
                    name: updated
```