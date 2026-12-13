<?php
/**
 * Elementor daļa: Hero lode.
 *
 * @package Latvijai_Futura
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$s = latvijai_part_settings( 'hero-visual', $args ?? array() );
?>
<div class="hero-visual" aria-hidden="true">
	<div class="orb">
		<span class="orb-ring orb-ring--1"></span>
		<span class="orb-ring orb-ring--2"></span>
		<span class="orb-ring orb-ring--3"></span>
		<span class="orb-chip orb-chip--1"><?php echo esc_html( $s['orb_chip_1'] ); ?></span>
		<span class="orb-chip orb-chip--2"><?php echo esc_html( $s['orb_chip_2'] ); ?></span>
		<span class="orb-chip orb-chip--3"><?php echo esc_html( $s['orb_chip_3'] ); ?></span>
		<span class="orb-chip orb-chip--4"><?php echo esc_html( $s['orb_chip_4'] ); ?></span>
		<span class="orb-core">
			<span class="orb-monogram"><?php echo esc_html( $s['orb_monogram'] ); ?></span>
		</span>
		<span class="orb-triad">
			<svg viewBox="0 0 220 220" fill="none" aria-hidden="true" focusable="false">
				<defs>
					<linearGradient id="latvijai-orb-flag" x1="18" y1="26" x2="202" y2="194" gradientUnits="userSpaceOnUse">
						<stop offset="0" stop-color="#b3122e"/>
						<stop offset=".3" stop-color="#e11d3f"/>
						<stop offset=".52" stop-color="#f4f1ea"/>
						<stop offset=".76" stop-color="#e11d3f"/>
						<stop offset="1" stop-color="#9e1b32"/>
					</linearGradient>
					<radialGradient id="latvijai-orb-red-halo">
						<stop offset="0" stop-color="#e11d3f" stop-opacity=".55"/>
						<stop offset="1" stop-color="#e11d3f" stop-opacity="0"/>
					</radialGradient>
					<linearGradient id="latvijai-orb-gold" x1="0" y1="0" x2="1" y2="1">
						<stop offset="0" stop-color="#fff3c4"/>
						<stop offset=".45" stop-color="#f2c14e"/>
						<stop offset="1" stop-color="#b07a12"/>
					</linearGradient>
					<radialGradient id="latvijai-orb-gold-halo">
						<stop offset="0" stop-color="#f2c14e" stop-opacity=".5"/>
						<stop offset="1" stop-color="#f2c14e" stop-opacity="0"/>
					</radialGradient>
				</defs>
				<path class="orb-triad-aura" d="M110 10 196.6 160 23.4 160Z" stroke="url(#latvijai-orb-flag)" stroke-width="8" stroke-linejoin="round" opacity=".24"/>
				<path class="orb-triad-line" d="M110 10 196.6 160 23.4 160Z" stroke="url(#latvijai-orb-flag)" stroke-width="1.6" stroke-linejoin="round"/>
				<path class="orb-triad-pulse" d="M110 10 196.6 160 23.4 160Z" stroke="#ffffff" stroke-width="1.3" stroke-linecap="round" stroke-dasharray="3 47" pathLength="100"/>
				<!-- Trīs zelta zvaigznes kā Brīvības piemineklī: Kurzeme, Vidzeme, Latgale. -->
				<g class="orb-triad-dot orb-triad-star orb-triad-star--1">
					<circle cx="110" cy="10" r="15" fill="url(#latvijai-orb-gold-halo)"/>
					<path d="M110.00 -0.50 112.53 6.52 119.99 6.76 114.09 11.33 116.17 18.49 110.00 14.30 103.83 18.49 105.91 11.33 100.01 6.76 107.47 6.52Z" fill="url(#latvijai-orb-gold)" stroke="#fff6d6" stroke-width=".5" stroke-linejoin="round"/>
				</g>
				<g class="orb-triad-dot orb-triad-star orb-triad-star--2">
					<circle cx="196.6" cy="160" r="15" fill="url(#latvijai-orb-gold-halo)"/>
					<path d="M205.69 165.25 198.35 163.93 194.42 170.27 193.40 162.88 186.16 161.10 192.88 157.85 192.33 150.41 197.49 155.79 204.40 152.97 200.88 159.55Z" fill="url(#latvijai-orb-gold)" stroke="#fff6d6" stroke-width=".5" stroke-linejoin="round"/>
				</g>
				<g class="orb-triad-dot orb-triad-star orb-triad-star--3">
					<circle cx="23.4" cy="160" r="15" fill="url(#latvijai-orb-gold-halo)"/>
					<path d="M14.31 165.25 19.12 159.55 15.60 152.97 22.51 155.79 27.67 150.41 27.12 157.85 33.84 161.10 26.60 162.88 25.58 170.27 21.65 163.93Z" fill="url(#latvijai-orb-gold)" stroke="#fff6d6" stroke-width=".5" stroke-linejoin="round"/>
				</g>
			</svg>
		</span>
	</div>
	<span class="hero-readout"><?php echo esc_html( $s['hero_readout'] ); ?></span>
</div>
