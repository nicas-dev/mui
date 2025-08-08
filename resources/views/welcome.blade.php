<x-layouts.app>
    <div id="navview" data-role="navview" data-expand-point="md">
        <div class="navview-pane">
            <x-logoNav>
                SCM
            </x-logoNav>
            <x-side>
                <x-sideHeader>
                    Demo Pages
                </x-sideHeader>
                <x-sideCollapse link="#" icon="mif-vpn-lock" text="Authentication">
                    <x-sideItem link="/login" icon="mif-enter">Login</x-sideItem>
                    <x-sideItem link="/register" icon="mif-clipboard">Register</x-sideItem>
                </x-sideCollapse>
                <x-sideHeader>
                    Sample Pages
                </x-sideHeader>
                <x-sideItem link="/samples/auth/login" icon="mif-person">About</x-sideItem>
                <x-sideItem link="/samples/auth/register" icon="mif-contacts">Contact</x-sideItem>

                <x-sideHeader>
                    Sample Pages
                </x-sideHeader>
                <x-sideItem link="/samples/auth/login" icon="mif-person">About</x-sideItem>
                <x-sideItem link="/samples/auth/register" icon="mif-contacts">Contact</x-sideItem>

                <x-sideHeader>
                    Sample Pages
                </x-sideHeader>
                <x-sideItem link="/samples/auth/login" icon="mif-person">About</x-sideItem>
                <x-sideItem link="/samples/auth/register" icon="mif-contacts">Contact</x-sideItem>

                <li class="item-header mt-auto"></li>
                <li>
                    <a href="https://pimenov.com.ua">
                        <span class="icon"><span class="mif-earth2"></span></span>
                        <span class="caption">About</span>
                    </a>
                </li>
            </x-side>
        </div>
        <div class="navview-content">
            <x-appBar>
                <x-appBarTitle></x-appBarTitle>
                <div class="app-bar-container ml-auto">
                    <div class="app-bar-item-static">
                    <input type="checkbox" data-role="theme-switcher" />
                </div>
                </div>
            </x-appBar>
                
            <main id="page-content">
                
            </main>
        </div>
    </div>
</x-layouts.app>