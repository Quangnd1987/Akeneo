# AcmeErpSyncBundle (Akeneo)

This bundle adds a "Đồng bộ sản phẩm từ ERP" button to the Product Grid toolbar in Akeneo PIM.
When clicked, it calls the /erp-sync/pull-products route that triggers a simple sync service.

## Install (developer)
1. Copy the `AcmeErpSyncBundle` folder into your Akeneo `src/` directory.
2. Add the bundle to `config/bundles.php`:
   ```
   Acme\Bundle\ErpSyncBundle\AcmeErpSyncBundle::class => ['all' => true],
   ```
3. Adjust the ERP API URL in `Service/ErpSyncService.php`.
4. Dump assets and build:
   ```
   php bin/console cache:clear --env=prod
   php bin/console pim:installer:assets
   yarn run webpack
   ```
5. Ensure the route `/erp-sync/pull-products` is reachable and secured as needed.

## Notes
- Replace the simple HTTP fetch in the service by a robust client (Guzzle) and add authentication.
- Map values, locales, scopes properly for production use.
