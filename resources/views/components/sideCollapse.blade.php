<li>
    <a href="{{$link}}" class="dropdown-toggle">
        <span class="icon"><span class="{{$icon}}"></span></span>
        <span class="caption">{{$text}}</span>
    </a>
    <ul class="navview-menu " data-role="collapse" data-collapsed="true">
        {{ $slot }}
    </ul>
</li>