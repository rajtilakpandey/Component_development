<?php
namespace Training\ViewModelHandsOn\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;

class Message implements ArgumentInterface
{
    public function getGreeting()
    {
        return "Hello from ViewModel!";
    }
}
