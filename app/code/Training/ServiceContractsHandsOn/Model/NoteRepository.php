<?php
namespace Training\ServiceContractsHandsOn\Model;

use Training\ServiceContractsHandsOn\Api\NoteRepositoryInterface;

class NoteRepository implements NoteRepositoryInterface
{
    protected $storage = [];

    public function getById($id)
    {
        return $this->storage[$id] ?? "Note not found!";
    }

    public function save($message)
    {
        $id = count($this->storage) + 1;
        $this->storage[$id] = $message;
        return $id;
    }
}
