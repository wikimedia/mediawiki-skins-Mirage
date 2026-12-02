<?php

namespace MediaWiki\Skins\Mirage\ResourceLoader;

use InvalidArgumentException;
use MediaWiki\ResourceLoader\Context as ResourceLoaderContext;
use MediaWiki\ResourceLoader\FileModule;
use MediaWiki\Skins\Mirage\Avatars\AvatarLookup;
use MediaWiki\Skins\Mirage\Avatars\NullAvatarLookup;
use Wikimedia\Minify\CSSMin;

class MirageAvatarResourceLoaderModule extends FileModule {
	private AvatarLookup $avatarLookup;

	/**
	 * @param array $options
	 * @param AvatarLookup $avatarLookup
	 */
	public function __construct(
		array $options,
		AvatarLookup $avatarLookup
	) {
		if ( $avatarLookup instanceof NullAvatarLookup ) {
			throw new InvalidArgumentException(
				'This ResourceLoader module can only be instantiated ' .
				'with an actual avatar lookup, not NullAvatarLookup!'
			);
		}

		parent::__construct( $options );

		$this->avatarLookup = $avatarLookup;
	}

	/**
	 * @inheritDoc
	 */
	public function getStyles( ResourceLoaderContext $context ): array {
		$styles = parent::getStyles( $context );

		$avatarUrl = CSSMin::buildUrlValue(
			$this->avatarLookup->getAvatarForUser( $context->getUserObj() )
		);

		$screenStyles = $styles['screen'] ?? '';
		$screenStyles .= <<<CSS
.skin-mirage-avatar-holder::before { background-image: $avatarUrl; }
CSS;
		$styles['screen'] = $screenStyles;

		return $styles;
	}
}
