import { __ } from '@wordpress/i18n';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { BaseControl, Button } from '@wordpress/components';
import { useSelect } from '@wordpress/data';

/**
 * The URL of an attachment in the given size (the full file when the size
 * doesn't exist), or '' while it loads or when there is none.
 *
 * @param {number} id   Attachment ID.
 * @param {string} size Image size slug.
 * @return {{url: string, alt: string}} URL and alt text.
 */
export function useMedia( id, size = 'medium' ) {
	return useSelect(
		( select ) => {
			const media = id ? select( 'core' ).getMedia( id ) : null;
			if ( ! media ) {
				return { url: '', alt: '' };
			}
			const sized = media.media_details?.sizes?.[ size ];
			return {
				url: sized?.source_url || media.source_url,
				alt: media.alt_text || '',
			};
		},
		[ id, size ]
	);
}

/**
 * An image from the media library as a sidebar control: a preview with
 * replace and remove buttons, or a select button.
 *
 * @param {Object}   props          Component props.
 * @param {string}   props.label    Control label.
 * @param {string}   props.help     Help text.
 * @param {number}   props.value    Attachment ID.
 * @param {Function} props.onChange Called with the new ID (0 when removed).
 */
export default function ImageControl( { label, help, value, onChange } ) {
	const { url } = useMedia( value );

	return (
		<BaseControl __nextHasNoMarginBottom help={ help }>
			<BaseControl.VisualLabel>{ label }</BaseControl.VisualLabel>
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ value }
					onSelect={ ( media ) => onChange( media.id ) }
					render={ ( { open } ) => (
						<div className="lohko-image-control">
							{ url && (
								<img
									src={ url }
									alt=""
									style={ {
										display: 'block',
										maxWidth: '100%',
										maxHeight: '120px',
										marginBottom: '8px',
									} }
								/>
							) }
							<Button
								__next40pxDefaultSize
								variant="secondary"
								onClick={ open }
							>
								{ value
									? __( 'Replace image', 'lohko' )
									: __( 'Select image', 'lohko' ) }
							</Button>
							{ !! value && (
								<Button
									__next40pxDefaultSize
									variant="tertiary"
									isDestructive
									onClick={ () => onChange( 0 ) }
								>
									{ __( 'Remove', 'lohko' ) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</BaseControl>
	);
}
