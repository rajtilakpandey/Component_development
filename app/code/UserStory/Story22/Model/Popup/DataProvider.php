<?php
namespace UserStory\Story22\Model\Popup;

use UserStory\Story22\Model\ResourceModel\Popup\CollectionFactory;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Psr\Log\LoggerInterface;

class DataProvider extends AbstractDataProvider
{
    protected $collection;
    protected $loadedData;
    protected $logger;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        LoggerInterface $logger,
        array $meta = [],
        array $data = []
    )
    {
        $this->collection = $collectionFactory->create();
        $this->logger = $logger;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        $this->logger->info('DataProvider getData executed');
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $items = $this->collection->getItems();
        foreach ($items as $popup) {
            $this->loadedData[$popup->getId()] = $popup->getData();
        }
        $this->logger->info('DataProvider getData returned', ['data' => $this->loadedData]);
        return $this->loadedData;
    }
}
