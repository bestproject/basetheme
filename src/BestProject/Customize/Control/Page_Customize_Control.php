<?php

namespace BestProject\Customize\Control;

use Walker_Page;
use WP_Customize_Control;
use WP_Post;
use WP_Query;

final class Page_Customize_Control extends WP_Customize_Control
{

    public $type = 'posts';

    public string $post_type = 'page';

    public string $post_status = 'publish';

    public function render_content(): void
    {

        ?>
        <div class="page_list_control">

            <?php if( !empty( $this->label ) ) { ?>
                <span class="customize-control-title" id="<?php echo esc_attr( $this->id ) ?>__label"><?php echo esc_html( $this->label ); ?></span>
            <?php } ?>

            <?php if( !empty( $this->description ) ) { ?>
                <span class="customize-control-description"><?php echo esc_html( $this->description ); ?></span>
            <?php } ?>

            <?php $options = $this->getOptions() ?>

            <?php $selected = (int)$this->value(); ?>
            <select id="<?php echo esc_attr( $this->id ); ?>" name="<?php echo esc_attr( $this->id ); ?>" class="pages_customize_control" <?php $this->link(); ?> aria-labelledby="<?php echo esc_attr( $this->id ) ?>__label">
                <option value=""><?php echo __('- Select -', 'bestproject') ?></option>
                <?php foreach ( $options as $key => $post ) {
                    /**
                     * @var array $post
                     */
                    ?>
                    <option value="<?php echo $post['ID'] ?>" <?php echo ($selected===$post['ID'] ? 'selected="':'') ?>>
                        <?php echo $post['title']?>
                    </option>
                <?php	} ?>
            </select>
        </div>
        <?php
    }

    private function getOptions(): array
    {
        return \BestProject\PostType\Page::getHierarchicalList();
    }
}