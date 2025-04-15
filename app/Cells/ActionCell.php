<?php

namespace App\Cells;

class ActionCell
{
    protected array $buttons = [];
    protected array $links = [];

    public function addButton($button): void
    {
        $this->buttons[] = $button;
    }

    public function addLink($link): void
    {
        $this->links[] = $link;
    }

    public function render($index = null): string
    {
        $items = '';
        foreach ($this->buttons as $button) {
            $items .= '<li><a class="dropdown-item" href="#">' . $button . '</a></li>';
        }
        if ($this->buttons and $this->links) {
            $items .= '  <li><hr class="dropdown-divider"></li>';
        }
        foreach ($this->links as $link) {
            $items .= '<li><a class="dropdown-item" href="' . $link . '">' . $link . '</a></li>';
        }
        return '<div class="btn-group dropup">
                    <button class="btn btn-sm btn-light dropdown-toggle rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">' . $items . '</ul>
                </div>';
    }
}