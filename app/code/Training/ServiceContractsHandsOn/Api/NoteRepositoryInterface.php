<?php
namespace Training\ServiceContractsHandsOn\Api;


interface NoteRepositoryInterface
{
    /**
     * Return a note message by ID
     *
     * @param int $id
     * @return string
     */
    public function getById($id);

    /**
     * Save a note message
     *
     * @param string $message
     * @return int
     */
    public function save($message);
}

