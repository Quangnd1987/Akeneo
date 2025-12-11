<?php

namespace Acme\Bundle\ErpSyncBundle\Service;

use Pim\Component\Catalog\Repository\ProductRepositoryInterface;
use Pim\Component\Catalog\Builder\ProductBuilderInterface;
use Pim\Component\Catalog\Saver\ProductSaverInterface;

class ErpSyncService
{
    protected $productRepo;
    protected $productBuilder;
    protected $productSaver;

    public function __construct(
        ProductRepositoryInterface $productRepo,
        ProductBuilderInterface $productBuilder,
        ProductSaverInterface $productSaver
    ) {
        $this->productRepo = $productRepo;
        $this->productBuilder = $productBuilder;
        $this->productSaver = $productSaver;
    }

    public function syncProducts()
    {
        // TODO: replace the sample ERP URL with your ERP endpoint
        $erpUrl = 'https://your-erp-api.example.com/products';

        // Basic example using file_get_contents - replace with Guzzle or your preferred HTTP client
        $opts = @file_get_contents($erpUrl);
        if (false === $opts) {
            throw new \RuntimeException('Cannot fetch data from ERP: ' . $erpUrl);
        }

        $data = json_decode($opts, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Invalid JSON from ERP');
        }

        foreach ($data as $item) {
            $sku = isset($item['sku']) ? $item['sku'] : null;
            if (empty($sku)) {
                continue;
            }

            $product = $this->productRepo->findOneByIdentifier($sku);

            if (!$product) {
                $product = $this->productBuilder->createProduct($sku);
            }

            // Example: set name & description (locale and scope set to null for simplicity)
            if (isset($item['name'])) {
                $product->setValue('name', null, null, $item['name']);
            }
            if (isset($item['description'])) {
                $product->setValue('description', null, null, $item['description']);
            }

            $this->productSaver->save($product);
        }
    }
}
