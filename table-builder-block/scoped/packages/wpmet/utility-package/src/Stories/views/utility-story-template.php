<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<style>
	.utility-stories-str {
		display: flex;
		flex-wrap: wrap;
		width: 100%;
		margin-bottom: 10px;
	}
	.utility-stories-str-thumb {
		width: 75px;
		padding-right: 7px;
		box-sizing: border-box;
		align-self: flex-start;
		padding-top: 5px;
	}
	.utility-stories-str-thumb img {
		width: 100%;
		display: block;
		min-height: 34px;
	}
	.utility-stories-str-desc.with-image {
		width: calc(100% - 75px);
		font-weight: 400;
		line-height: 1.5;
		font-size: 13px;
	}
	.utility-stories-str-desc a {
		font-weight: 500;
		color: #0073aa;
		text-decoration: none;
		padding-bottom: 5px;
		display: inline-block;
	}
	.utility-stories-str:last-child {
		margin-bottom: 0;
	}
	.utility-stories-str-desc span {
	display: block;
	}
	.utility-bullet-wall {
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background-color: black;
		display: inline-block;
		margin: 0 5px;
	}
	.utility-dashboard-widget-block {
		width: 100%;
	}
	.utility-dashboard-widget-block .utility-title-bar a{
		color: #23282d;
		font-weight: 400;
		font-size: 12px;
	}
	.utility-dashboard-widget-block .utility-title-bar {
		display: table;
		width: 100%;
		-webkit-box-shadow: 0 5px 8px rgba(0, 0, 0, 0.05);
		box-shadow: 0 5px 8px rgba(0, 0, 0, 0.05);
		margin: 0 -12px 8px;
		padding: 0 12px 12px;
	}
	.utility-dashboard-widget-block .utility-footer-bar {
		border-top: 1px solid #eee;
		padding-top: 1rem;
	}
	.utility-dashboard-widget-block .utility-footer-bar a {
		padding: 0 5px;
	}
	.utility-dashboard-widget-block a {
		text-decoration: none;
		font-size: 14px;
		color: #007cba;
		font-weight: 600;
	}
	.utility-stories-str .utility-banner {
		width: 100%;
	}
	.utility-dashboard-widget-block .dashicons {
		vertical-align: middle;
		font-size: 17px;
	}
</style>

<div class="utility-dashboard-widget-block">
	<div class="utility-title-bar">
		<?php
		$table_builder_plugin_links = apply_filters('wpmet/stories/plugin_links', []); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Public hook shared by all Wpmet plugins.
		foreach ($table_builder_plugin_links as $table_builder_key => $link) {
			echo '<a target="_blank" rel="noopener noreferrer" href="' . esc_url($link[1]) . '"> ' . esc_html($link[0]) . '</a>';
			if (isset($table_builder_plugin_links[$table_builder_key + 1])) {
				echo '<div class="utility-bullet-wall"></div>';
			}
		}
		?>
	</div>
</div>

<?php 
foreach ( $this->stories as $table_builder_story ) :
	if ( $table_builder_story['type'] === 'news' || $table_builder_story['type'] === '' ) :
		?>
		<div class="utility-stories-str <?php echo ( ( isset( $table_builder_story['story_image'] ) && $table_builder_story['story_image'] != '' ) ? 'with-image' : '' ); ?>">
			<?php if ( isset( $table_builder_story['story_image'] ) && $table_builder_story['story_image'] != '' ) : ?>
				<div class="utility-stories-str-thumb">
					<img src="<?php echo esc_url( $table_builder_story['story_image'] ); ?>" />
				</div>
			<?php endif; ?>

			<div  class="utility-stories-str-desc">

				<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $table_builder_story['story_link'] ); ?>">
					<?php echo esc_html( $table_builder_story['title'] ); ?>
				</a>

				<?php if ( isset( $table_builder_story['description'] ) && $table_builder_story['description'] != '' ) : ?>
					<span><?php echo esc_html( $table_builder_story['description'] ); ?>  </span>
				<?php endif; ?>
				
			</div>
		</div>
		<?php
	elseif ( $table_builder_story['type'] === 'banner' ) :
		?>
		<div class="utility-stories-str">
			<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $table_builder_story['story_link'] ); ?>">
				<img class="utility-banner" src="<?php echo isset( $table_builder_story['story_image'] ) && $table_builder_story['story_image'] != '' ? esc_url($table_builder_story['story_image']) : '#'; ?>" />
			</a>
		</div>
		<?php
	endif;
endforeach;
?>

<div class="utility-dashboard-widget-block">
	<div class="utility-footer-bar">
		<?php foreach ( $this->get_footer_links() as $table_builder_footer_link ) : ?>
			<a href="<?php echo esc_url( $table_builder_footer_link['url'] ); ?>" target="_blank" rel="noopener noreferrer"<?php echo ( isset( $table_builder_footer_link['style'] ) && $table_builder_footer_link['style'] !== '' ) ? ' style="' . esc_attr( $table_builder_footer_link['style'] ) . '"' : ''; ?>>
				<?php echo esc_html( $table_builder_footer_link['label'] ); ?>
				<span aria-hidden="true" class="dashicons dashicons-external"></span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
