module.exports = {
	content: [
		'./*.php',
		'./template-parts/**/*.php',
		'./template-pages/**/*.php',
		'./inc/**/*.php',
		'./assets/js/**/*.js',
	],
	theme: {
		extend: {
			colors: {
				brand: '#4f46e5',
				'brand-dark': '#4338ca',
				'stroke-accent': '#6366f1',
			},
			fontFamily: {
				sans: [
					'system-ui',
					'-apple-system',
					'Segoe UI',
					'Roboto',
					'sans-serif',
				],
				mono: [
					'ui-monospace',
					'SFMono-Regular',
					'Menlo',
					'monospace',
				],
			},
			maxWidth: {
				content: '72rem',
			},
			backgroundImage: {
				'chrome-grid':
					'linear-gradient(rgba(99,102,241,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(99,102,241,0.06) 1px, transparent 1px)',
				'chrome-grid-soft':
					'linear-gradient(rgba(99,102,241,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(99,102,241,0.04) 1px, transparent 1px)',
			},
			backgroundSize: {
				'grid-32': '32px 32px',
				'grid-24': '24px 24px',
			},
			boxShadow: {
				'focus-brand': '0 0 0 4px rgba(79,70,229,0.12)',
			},
			gridTemplateColumns: {
				single: '1fr 340px',
				contact: '1.1fr 0.9fr',
			},
			transitionTimingFunction: {
				reveal: 'cubic-bezier(0.22, 1, 0.36, 1)',
			},
			keyframes: {
				'soft-pulse': {
					'0%, 100%': { opacity: '1' },
					'50%': { opacity: '0.35' },
				},
				'draw-stroke': {
					to: { strokeDashoffset: '0' },
				},
			},
			animation: {
				'soft-pulse': 'soft-pulse 1.8s ease-in-out infinite',
				'draw-stroke': 'draw-stroke 1.1s forwards',
			},
			spacing: {
				nav: '4rem',
				'nav-offset': '5.25rem',
			},
			zIndex: {
				nav: '40',
			},
			aspectRatio: {
				card: '16 / 10',
				preview: '16 / 8.5',
			},
		},
	},
	plugins: [
		require( '@tailwindcss/forms' )( { strategy: 'class' } ),
	],
};
