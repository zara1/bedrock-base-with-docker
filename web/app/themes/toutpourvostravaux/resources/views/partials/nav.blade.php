<div class="navbar-collapse" id="navbarNav">
    @if (has_nav_menu('primary_navigation'))
        {!! wp_nav_menu([
            'theme_location' => 'primary_navigation',
            'menu_class' => 'navbar-nav ms-auto',
            'container' => false,
            'echo' => false,
            'walker' => new \App\MenuWalker(),
        ]) !!}
    @endif
</div>