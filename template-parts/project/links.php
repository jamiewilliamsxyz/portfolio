<?php
$github_url_2 = get_field( 'jpt_github_url_2' );

jpt_print_link( get_field( 'jpt_live_url' ), 'Live Site' );
jpt_print_link( get_field( 'jpt_github_url' ), 'GitHub' );
jpt_print_link( $github_url_2, 'GitHub (' . basename( (string) $github_url_2 ) . ')' );
