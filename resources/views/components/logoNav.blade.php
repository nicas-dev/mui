<div class="logo-container">
    <button class="pull-button">
        <span class="mif-menu"></span>
    </button>
    <a href="/" class="d-flex flex-align-center text-logo bg-transparent" style="width: calc(100% - 54px)">
        <img src={{asset('images/logo.png')}} alt="logo" height="30" width="30" class="border-radius-half"/>
        <div class="enlarge-2 ml-3 text-weight-9">{{$slot}}</div>
    </a>
</div>
