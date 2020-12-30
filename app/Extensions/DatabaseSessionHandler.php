<?php

namespace App\Extensions;

class DatabaseSessionHandler extends \Illuminate\Session\DatabaseSessionHandler
{
    protected function addRequestInformation(&$payload)
    {
        parent::addRequestInformation($payload);

        // Remove user-agent, since we don't want to save this
        unset($payload['user_agent']);

        return $this;
    }


}
