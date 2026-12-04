<?php
/**
 * Contrato dos módulos que registram hooks.
 *
 * @package Thunay_Portfolio
 */

namespace Thunay\Portfolio;

defined( 'ABSPATH' ) || exit;

interface Module {
	/**
	 * Registra os hooks do módulo.
	 */
	public function register(): void;
}
