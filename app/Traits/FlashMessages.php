<?php
namespace App\Traits;

trait FlashMessages
{
    protected function flashSuccess($message)
    {
        session()->flash('message', $message);
        session()->flash('alertType', 'Success');
    }

    protected function flashDanger($message)
    {
        session()->flash('message', $message);
        session()->flash('alertType', 'Danger');
    }

    protected function flashWarning($message)
    {
        session()->flash('message', $message);
        session()->flash('alertType', 'Warning');
    }

    protected function flashInfo($message)
    {
        session()->flash('message', $message);
        session()->flash('alertType', 'Info');
    }
}