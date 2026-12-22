<?php

namespace App\View\Composers;

use App\Models\footers;
use Illuminate\View\View;

class FooterComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $footerData = footers::getFooterData();
        
        $view->with('footerData', $footerData);
    }
}
