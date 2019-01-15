<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>


<script type="text/html" id="tmpl-fmwp-forums-list">
	<div class="um-nav-edit">

		<div class="clear"></div>

		<h4 style="margin-bottom: 0.6em;"><?php _e( "Ultimate Member Menu Settings", 'ultimate-member' ) ?></h4>

		<p class="description description-wide um-nav-mode">
			<label for="edit-menu-item-um_nav_public-{{data.menuItemID}}">
				<?php _e( "Who can see this menu link?", 'ultimate-member' ); ?><br/>
				<select id="edit-menu-item-um_nav_public-{{data.menuItemID}}"
				        name="menu-item-um_nav_public[{{data.menuItemID}}]" style="width:100%;">
					<option value="0" <# if( data.restriction_data.um_nav_public == '0' ){ #>selected="selected"<# } #>>
					<?php _e( 'Everyone', 'ultimate-member' ) ?>
					</option>
					<option value="1" <# if( data.restriction_data.um_nav_public == '1' ){ #>selected="selected"<# } #>>
					<?php _e( 'Logged Out Users', 'ultimate-member' ) ?>
					</option>
					<option value="2" <# if( data.restriction_data.um_nav_public == '2' ){ #>selected="selected"<# } #>>
					<?php _e( 'Logged In Users', 'ultimate-member' ) ?>
					</option>
				</select>
			</label>
		</p>
		<p class="description description-wide um-nav-roles" <# if( data.restriction_data.um_nav_public == '2' ){ #>style="display: block;"<# } #>>
		<?php _e( "Select the member roles that can see this link", 'ultimate-member' ) ?><br/>

		<?php $options = UM()->roles()->get_roles( false, array( 'administrator' ) );
		$i = 0;
		$html = '';
		$columns = 2;
		while ( $i < $columns ) {
			$per_page = ceil( count( $options ) / $columns );
			$section_fields_per_page = array_slice( $options, $i * $per_page, $per_page );
			$html .= '<span class="um-form-fields-section" style="width:' . floor( 100 / $columns ) . '% !important;">';

			foreach ( $section_fields_per_page as $k => $title ) {
				$id_attr = ' id="edit-menu-item-um_nav_roles-{{data.menuItemID}}_' . $k . '" ';
				$for_attr = ' for="edit-menu-item-um_nav_roles-{{data.menuItemID}}_' . $k . '" ';
				$html .= "<label $for_attr>
		                            <input type='checkbox' {$id_attr} name='menu-item-um_nav_roles[{{data.menuItemID}}][{$k}]' value='1' <# if( _.contains( data.restriction_data.um_nav_roles,'{$k}' ) ){ #>checked='checked'<# } #> />
		                            <span>{$title}</span>
		                        </label>";
			}

			$html .= '</span>';
			$i++;
		}

		echo $html; ?>
		</p>


	</div>
	<# if ( data.users.length > 0 ) { #>
		<# _.each( data.users, function( user, key, list ) { #>
		<# }); #>
	<# } #>

	<div>
		<div>Author Avatar</div>
		<div>
			<h3>Title</h3>
			<div>Author Display Name</div>
			<div>Last Upgrade</div>
			<div>Topics Count</div>
		</div>
		<div>Subscribers Avatars</div>

	</div>

	<div class="clear"></div>
</script>