<?php
namespace Training\ServiceContractsHandsOn\Controller\Note;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Training\ServiceContractsHandsOn\Api\NoteRepositoryInterface;

class Index extends Action
{
    protected $noteRepository;

    public function __construct(
        Context $context,
        NoteRepositoryInterface $noteRepository
    ) {
        parent::__construct($context);
        $this->noteRepository = $noteRepository;
    }

    public function execute()
    {
        // Use our service contract!
        $id = $this->noteRepository->save("Hello from frontend!");
        $message = $this->noteRepository->getById($id);

        // Simple plain output (no template for minimal demo)
        echo "Saved note with ID {$id}: " . $message;
        exit;
    }
}
