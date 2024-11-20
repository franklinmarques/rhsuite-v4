<?php

namespace App\Libraries;

class MenuBuilder
{
    private array $menu;
    private bool $activeUrl = false;
    private string $activeTitle = '404';
    public readonly string $activeIcon;
    private string $data;

    public function __construct()
    {
        $this->menu = self::getMenu();
        $data = '';
        $activeIcon = '';
        foreach ($this->menu as $item) {
            $data .= $this->setItem($item);
            if ($this->activeUrl and array_key_exists('icon', $item)) {
                $this->activeTitle = $item['title'];
                $activeIcon = "fa fa-{$item['icon']}";
            }
            $this->activeUrl = false;
        }
        $this->activeIcon = $activeIcon;
        $this->data = $data;
    }

    public static function getMenu($tipo = '')
    {
        if (is_file(APPPATH . "Menus/$tipo.php")) {
            return include APPPATH . "Menus/$tipo.php";
        }
        if (session('tipo') == 'administrador') {
            return include APPPATH . 'Menus/administrador.php';
        } elseif (session('tipo') == 'empresa') {
            return include APPPATH . 'Menus/empresa.php';
        }
        return [];
    }

    public function __toString(): string
    {
        return $this->data;
    }

    public function getTitle(): string
    {
        return $this->activeTitle;
    }

    public function setTitle($title): void
    {
        $this->activeTitle = $title;
    }

    private function setItem($item, $subLevel = false): string
    {
        if (array_key_exists('children', $item)) {
            return $this->setSubMenu($item, $subLevel);
        }
        $title = array_key_exists('title', $item) ? $item['title'] : '';
        $icon = array_key_exists('icon', $item) ? '<i class="fa fa-' . $item['icon'] . '"></i> ' : '';
        $url = array_key_exists('route', $item) ? url_to($item['route']) : '#';
        $isActive = '';
        if ($url == current_url()) {
            $isActive = ' class="active"';
            $this->activeUrl = true;
            if (empty($this->activeTitle)) {
                $this->activeTitle = $item['title'];
            }
        }
        return '<li>
                    <a href="' . $url . '"' . $isActive . '>
                        ' . $icon . '<span>' . $title . '</span>
                    </a>
                </li>';
    }

    private function setSubMenu($item, $subLevel = false): string
    {
        $title = array_key_exists('title', $item) ? $item['title'] : '';
        $icon = array_key_exists('icon', $item) ? '<i class="fa fa-' . $item['icon'] . '"></i> ' : '';
        $subItems = '';
        if (is_array($item['children'])) {
            foreach ($item['children'] as $item) {
                $subItems .= $this->setItem($item, array_key_exists('children', $item));
            }
        }
        $isActive = $this->activeUrl ? ' active' : '';
        if ($subLevel) {
            $this->activeTitle = $item['title'];
            return '<li class="dcjq-parent-li">
                        <a href="javascript:void(0);" class="dcjq-parent' . $isActive . '">
                            <span>' . $title . '</span>
                            <span class="dcjq-icon"></span>
                        </a>
                        <ul class="menu">
                            ' . $subItems . '
                        </ul>
                    </li>';
        }
        return '<li class="dcjq-parent-li sub-menu">
                    <a href="javascript:void(0);" class="dcjq-parent' . $isActive . '">
                        ' . $icon . '
                        <span>' . $title . '</span>
                        <span class="dcjq-icon"></span>
                    </a>
                    <ul class="sub">
                        ' . $subItems . '
                    </ul>
                </li>';
    }
}
