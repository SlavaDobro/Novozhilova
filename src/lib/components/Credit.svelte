<a class="credit" href="https://zerobounce.ru/" target="_blank" rel="noopener">
	<span class="words">Сайт<br />с&nbsp;нуля</span>
	<svg viewBox="0 0 346 148" aria-hidden="true" focusable="false">
		<path class="trace" d="M0 0h8v74H0zM0 78h8v36H0zM0 119h8v12H0zM0 136h8v12H0z" />
		<path d="M23 0h38v7L30 51h32v7H21.5v-7L52 7H23zM72 0h36v7H79.5v18.5H102V32H79.5v19H108v7H72zM195 90h6.5l29.5 41.5V90h8v58h-6.5L203 105.5V148h-8zM309 90h36v7h-28.5v18.5H339v6.5h-22.5v19H346v7h-37z" />
		<path class="line" d="M123 58V3.75h17.5a13.5 13.5 0 0 1 0 27H123M141.5 31 155 58M30 90v58M30 93.75h16.5a11.75 11.75 0 0 1 0 23.5H30M46.5 117.25h.75a13.5 13.5 0 0 1 0 27H30M142 90v36.75a17.5 17.5 0 0 0 35 0V90M297 101.5a25.2 25.2 0 1 0 0 35" />
		<ellipse class="line" cx="194.3" cy="29" rx="23.5" ry="25.25" />
		<ellipse class="line" cx="100" cy="119" rx="23.5" ry="25.25" />
	</svg>
	<span class="sr-only">Zero Bounce (в новой вкладке)</span>
</a>

<style>
	.credit {
		display: inline-flex;
		align-items: center;
		gap: 0.65rem;
		min-height: 2.75rem;
		text-decoration: none;
	}

	/* две строки подписи стоят вровень с двумя строками логотипа */
	.credit .words {
		padding-top: 0.15rem;
		line-height: 1.37rem;
		text-align: right;
	}

	@media (max-width: 639px) {
		.credit .words {
			text-align: left;
		}
	}

	.credit svg {
		flex-shrink: 0;
		width: auto;
		height: 2.25rem;
		fill: currentColor;
	}

	.credit .line {
		fill: none;
		stroke: currentColor;
		stroke-width: 7.5;
	}

	/* черта логотипа — затухающий отскок: при наведении схлопывается в ноль и приземляется другой стороной */
	.credit .trace {
		transform-box: fill-box;
		transform-origin: center;
	}

	.credit:focus-visible .trace {
		transform: scaleY(-1);
	}

	@media (hover: hover) {
		.credit:hover .trace {
			transform: scaleY(-1);
		}
	}

	@media (prefers-reduced-motion: no-preference) {
		.credit .trace {
			transition: transform 700ms ease-out;
			transition-timing-function: linear(0, 0.06, 0.25, 0.56, 1 36%, 0.81, 0.75 54%, 0.81, 1 73%, 0.94 82%, 1 91%, 0.985, 1);
		}
	}
</style>
