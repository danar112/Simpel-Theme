/**
 * Infinite Scroll for Simpel Theme.
 *
 * Fetches next page of posts via WP REST API and appends to container.
 * Activated via body class 'infinite-scroll-enabled'.
 *
 * @returns {void}
 */
export function initInfiniteScroll() {
	if ( ! document.body.classList.contains( 'infinite-scroll-enabled' ) ) {
		return;
	}

	const container = document.querySelector( '.entry-list' );
	if ( ! container ) {
		return;
	}

	let currentPage = 1;
	let isLoading   = false;
	let hasMore     = true;

	/**
	 * Get REST API base URL from data attribute.
	 *
	 * @returns {string}
	 */
	const getRestBase = () => {
		const body = document.body;
		return body.dataset.restBase || '/wp-json';
	};

	/**
	 * Get posts per page from data attribute.
	 *
	 * @returns {number}
	 */
	const getPostsPerPage = () => {
		const body = document.body;
		return parseInt( body.dataset.postsPerPage || '6', 10 );
	};

	/**
	 * Muat halaman berikutnya.
	 *
	 * @returns {Promise<void>}
	 */
	const loadMore = async () => {
		if ( isLoading || ! hasMore ) {
			return;
		}

		isLoading = true;

		const button = document.querySelector( '.infinite-scroll-load-more' );
		if ( button ) {
			button.classList.add( 'is-loading' );
			button.setAttribute( 'aria-busy', 'true' );
		}

		const perPage = getPostsPerPage();
		const restBase = getRestBase();

		try {
			const response = await fetch(
				`${restBase}/wp/v2/posts?per_page=${perPage}&paged=${currentPage}`,
				{
					headers: {
						'X-WP-Nonce': document.body.dataset.restNonce || '',
					},
				}
			);

			if ( ! response.ok ) {
				throw new Error( 'Network response was not ok' );
			}

			const posts = await response.json();

			if ( posts.length === 0 ) {
				hasMore = false;
				return;
			}

			currentPage += 1;

			// Render posts using a simple template
			posts.forEach( ( post ) => {
				const article = renderPost( post );
				container.appendChild( article );
			} );
		} catch ( error ) {
			console.error( 'Infinite scroll error:', error );
			hasMore = false;
		} finally {
			isLoading = false;

			if ( button ) {
				button.classList.remove( 'is-loading' );
				button.setAttribute( 'aria-busy', 'false' );
			}

			if ( ! hasMore && button ) {
				button.style.display = 'none';
			}
		}
	};

	/**
	 * Render a single post article element from REST API response.
	 *
	 * @param {Object} post Post object from REST API.
	 * @returns {HTMLElement}
	 */
	const renderPost = ( post ) => {
		const template = document.createElement( 'template' );
		let html = `
			<article id="post-${post.id}" class="post-list-item entry">
		`;

		if ( post.featured_media && post._embedded && post._embedded['wp:featuredmedia'] ) {
			const media = post._embedded['wp:featuredmedia'][0];
			if ( media.source_url ) {
				html += `
					<a class="post-list-thumb" href="${post.link}" tabindex="-1" aria-hidden="true">
						<img src="${media.source_url}" alt="" class="h-auto w-full" loading="lazy" decoding="async" />
					</a>
				`;
			}
		}

		html += `
					<header class="entry-header">
						<h2 class="post-list-title">
							<a href="${post.link}">${post.title.rendered}</a>
						</h2>
						<div class="entry-meta">
							<span class="meta-item"><time class="entry-date published" datetime="${post.date}">${new Date( post.date ).toLocaleDateString( 'id-ID', { year: 'numeric', month: 'long', day: 'numeric' } )}</time></span>
						</div>
					</header>
					<p class="post-list-excerpt">${post.excerpt.rendered.replace( /<[^>]*>/g, '' ).substring( 0, 150 )}…</p>
					<a class="post-list-more" href="${post.link}">Baca selengkapnya</a>
				</article>
		`;

		template.innerHTML = html.trim();
		return template.content.firstElementChild;
	};

	// Initial setup
	currentPage = 2; // first page already rendered by PHP

	// Listen for scroll near bottom
	let ticking = false;

	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking && ! isLoading && hasMore && ( window.innerHeight + window.scrollY ) >= document.body.offsetHeight - 300 ) {
				ticking = true;
				window.requestAnimationFrame( () => {
					loadMore().finally( () => { ticking = false; } );
				} );
			}
		},
		{ passive: true }
	);
}