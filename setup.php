<?php
require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
$editor = get_user_by( 'login', 'admin' );
wp_set_current_user( $editor->ID );
$importer = TablePress::load_class( 'TablePress_Import', 'class-import.php', 'classes' );
$round_one = file_get_contents( '/tmp/round-one.csv' );
$result = $importer->run( array(
    'source' => 'form-field', 'form-field' => $round_one, 'type' => 'add',
    'existing_table' => '', 'legacy_import' => false,
) );
if ( is_wp_error( $result ) || empty( $result['tables'][0]['id'] ) ) {
    throw new RuntimeException( 'TablePress could not import the opening round.' );
}
$id = $result['tables'][0]['id'];
$table = TablePress::$model_table->load( $id, true, true );
$table['name'] = 'Harbor Hall results';
$table['options']['use_datatables'] = false;
TablePress::$model_table->save( $table );

$page = wp_insert_post( array(
    'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Harbor Hall results',
    'post_name' => 'harbor-hall-results', 'post_content' => '[table id=' . $id . ' /]',
), true );
if ( is_wp_error( $page ) ) {
    throw new RuntimeException( 'WordPress could not create the results page.' );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $page );

// The reader edition stages the same page first, then replaces only its data.
if ( file_exists( '/tmp/official-register.csv' ) ) {
    $final = $importer->run( array(
        'source' => 'form-field', 'form-field' => file_get_contents( '/tmp/official-register.csv' ),
        'type' => 'replace', 'existing_table' => $id, 'legacy_import' => false,
    ) );
    if ( is_wp_error( $final ) || empty( $final['tables'][0]['id'] ) || (string) $final['tables'][0]['id'] !== (string) $id ) {
        throw new RuntimeException( 'TablePress could not replace the original results table.' );
    }
}
