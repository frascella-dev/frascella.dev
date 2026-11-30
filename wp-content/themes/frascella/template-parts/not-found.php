<?php
/**
 * The 404's body: the «not found» state (template-parts/state.php) — the window with only
 * its number in it, and the four ways out instead of a search box. Printed by 404.php, and
 * by index.php when a list it falls back to is empty.
 */

defined('ABSPATH') || exit;

get_template_part('template-parts/state', null, ['kind' => 'notfound']);
