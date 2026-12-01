<?php
$parent=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Parent fixture']);
$child=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Child fixture','post_parent'=>$parent]);
$other=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Other fixture']);
$GLOBALS['post']=get_post($parent);
$html=do_shortcode('[child-pages]');
if (!str_contains($html,'Child fixture') || str_contains($html,'Other fixture') || str_contains($html,'Parent fixture')) throw new RuntimeException('Child page selection failed');
$html=do_shortcode('[list-pages include="'.$other.'"]');
if (!str_contains($html,'Other fixture') || str_contains($html,'Child fixture')) throw new RuntimeException('Explicit page selection failed');
