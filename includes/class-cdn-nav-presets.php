<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
class CDN_Nav_Presets {
    public static function all() {
        $px = static function( $n ) { return array( 'size' => $n, 'unit' => 'px' ); };
        $pad = static function( $t, $r, $b, $l, $unit = 'px' ) { return array( 'top' => $t, 'right' => $r, 'bottom' => $b, 'left' => $l, 'unit' => $unit, 'isLinked' => false ); };
        $base = array(
            'menu_layout' => 'row', 'menu_layout_tablet' => 'row', 'menu_layout_mobile' => 'row',
            'open_on' => 'hover', 'show_top_arrows' => '', 'collapse' => 'tablet',
            'gap' => $px(0), 'width' => $px(300), 'offset' => $px(8), 'radius' => $px(12),
            'duration' => 260, 'scroll_color_duration' => 300, 'scroll_threshold' => 80,
            'alignment' => 'flex-end', 'top_padding' => $pad(12,16,12,16), 'sub_padding' => $pad(12,16,12,16), 'panel_padding' => $pad(8,8,8,8),
            'top_radius' => $px(6), 'sub_radius' => $px(6), 'panel_border_border' => 'none',
            'panel_shadow_box_shadow_type' => '', 'panel_shadow_box_shadow' => array('horizontal'=>0,'vertical'=>12,'blur'=>40,'spread'=>0,'color'=>'#17243b24'),
            'header_enabled' => 'yes', 'header_when_hidden' => 'yes', 'header_scope' => 'container',
            'header_sticky' => 'yes', 'header_sticky_start' => 'top', 'header_offset' => 0,
            'header_shrink' => '', 'header_fill_viewport' => '', 'header_duration' => 300,
            'header_height_before' => $px(104), 'header_height_after' => $px(104),
            'header_padding_before' => $pad(0,10,0,10), 'header_padding_after' => $pad(0,10,0,10),
            'header_max_width' => $px(1500), 'logo_width_before' => $px(84), 'logo_width_after' => $px(84),
            'logo_height_before' => $px(84), 'logo_height_after' => $px(84),
            'header_bg_before' => '#FFFFFF', 'header_bg_after' => '#FFFFFF',
            'header_overlay' => '', 'header_transparent' => '', 'scroll_colors' => '',
            'cta_enabled' => 'yes', 'cta_mobile' => '', 'cta_padding' => $pad(12,24,12,24), 'cta_radius' => $px(0),
            'cta_type_typography'=>'custom','cta_type_font_family'=>'Playfair Display','cta_type_font_size'=>$px(16),'cta_type_font_weight'=>'600','cta_type_letter_spacing'=>$px(2.56),'cta_type_line_height'=>array('size'=>1,'unit'=>'em'),
            'cta_text_color'=>'#FFFFFF','cta_hover_text_color'=>'#FFFFFF',
            'popup_link_enabled'=>'yes', 'preset_layout'=>'header',
        );
        foreach ( array('top'=>14.4,'sub'=>12.8,'back'=>12.8,'mobile'=>14.4) as $key=>$size ) {
            $base[$key.'_type_typography']='custom'; $base[$key.'_type_font_family']='Poppins'; $base[$key.'_type_font_size']=$px($size); $base[$key.'_type_font_weight']='600'; $base[$key.'_type_line_height']=array('size'=>1.4,'unit'=>'em');
            foreach (array('normal','hover','active') as $state) { $base[$key.'_'.$state.'_background-color']='transparent'; $base[$key.'_'.$state.'_border-color']='transparent'; }
        }
        $globals=array('panel_bg'=>'globals/colors?id=accent','top_normal_color'=>'globals/colors?id=primary','top_hover_color'=>'globals/colors?id=accent','top_active_color'=>'globals/colors?id=primary','cta_background'=>'globals/colors?id=primary','cta_hover_background'=>'globals/colors?id=accent','popup_icon_color'=>'globals/colors?id=primary','phone_color'=>'globals/colors?id=primary','social_color'=>'globals/colors?id=primary');
        foreach(array('normal','hover','active') as $state){$base['sub_'.$state.'_color']='#FFFFFF';$base['back_'.$state.'_color']='#FFFFFF';}
        $base['__globals__']=$globals;
        $normal=$base;
        $transparent=$base;
        $transparent['header_overlay']='yes';$transparent['header_transparent']='yes';$transparent['scroll_colors']='yes';
        $transparent['scroll_top_normal_color']='#FFFFFF';$transparent['scroll_top_hover_color']='#FFFFFF';
        $transparent['__globals__']=array_merge($globals,array('scroll_top_hover_color'=>'globals/colors?id=accent','scroll_scrolled_normal_color'=>'globals/colors?id=primary','scroll_scrolled_hover_color'=>'globals/colors?id=accent'));
        $vertical=$base;
        $vertical=array_replace($vertical,array('preset_layout'=>'vertical','menu_layout'=>'column','menu_layout_tablet'=>'column','menu_layout_mobile'=>'column','open_on'=>'click','collapse'=>'never','gap'=>$px(9),'offset'=>$px(10),'radius'=>$px(11),'alignment'=>'flex-start','top_padding'=>$pad(0,0,0,0),'header_scope'=>'widget','header_sticky'=>'','header_fill_viewport'=>'yes','header_height_before'=>$px(0),'header_height_after'=>$px(0),'header_padding_before'=>$pad(0,96,0,96),'header_padding_after'=>$pad(0,96,0,96),'header_padding_before_mobile'=>$pad(25,5,5,5,'%'),'header_padding_after_mobile'=>$pad(25,5,5,5,'%'),'logo_width_before'=>$px(277),'logo_height_before'=>$px(277),'logo_width_before_mobile'=>$px(123),'logo_height_before_mobile'=>$px(123),'top_type_font_size'=>$px(19.2),'cta_mobile'=>'yes','popup_link_enabled'=>'','panel_shadow_box_shadow'=>array('horizontal'=>0,'vertical'=>0,'blur'=>0,'spread'=>0,'color'=>'transparent')));
        $vertical['__globals__']=array_merge($globals,array('panel_bg'=>'globals/colors?id=secondary','top_normal_color'=>'globals/colors?id=text','top_hover_color'=>'globals/colors?id=primary','top_active_color'=>'globals/colors?id=primary'));
        $presets = array('transparent'=>$transparent,'normal'=>$normal,'vertical'=>$vertical);
        // Reset preset-owned responsive values when switching between designs.
        foreach ( $presets as &$preset ) {
            foreach ( array('menu_layout','gap','width','offset','radius','alignment','top_padding','sub_padding','panel_padding','top_radius','sub_radius','header_height_before','header_height_after','header_padding_before','header_padding_after','header_max_width','logo_width_before','logo_width_after','logo_height_before','logo_height_after','cta_padding','cta_radius','top_type_font_size','sub_type_font_size','back_type_font_size','mobile_type_font_size','cta_type_font_size') as $key ) {
                foreach ( array('tablet','mobile') as $device ) {
                    if ( ! array_key_exists($key.'_'.$device,$preset) ) { $preset[$key.'_'.$device] = $preset[$key]; }
                }
            }
        }
        unset($preset);
        return $presets;
    }
}
