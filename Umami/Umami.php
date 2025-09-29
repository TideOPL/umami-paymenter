<?php

namespace Paymenter\Extensions\Others\Umami;

use App\Classes\Extension\Extension;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\HtmlString;

class Umami extends Extension 
{
    /**
     * Get all the configuration for the extension
     * 
     * @param array $values
     * @return array
     */
    public function getConfig($values = [])
    {
        return [
            [
                'name' => 'website_id',
                'label' => 'Umami Website ID',
                'type' => 'text',
                'description' => 'Example: XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX',
                'required' => true,
                'validation' => 'string',
            ],
        ];
    }

    public function boot()
    {
        Event::listen('head', function () {
            $measurementId = trim((string) $this->config('website_id'));
            if ($measurementId === '') {
                return;
            }

            $id = e($measurementId);
            $head = '<script defer src="https://cloud.umami.is/script.js" data-website-id="' . $id . '"></script>';

            return ['view' => new HtmlString($head)];
        });
    }
}