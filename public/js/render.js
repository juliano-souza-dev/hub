const $ = (selector, root = document) => root.querySelector(selector);

function escapeHtml(value) {
  const element = document.createElement('div');

  element.textContent = value ?? '';

  return element.innerHTML;
}

function youtubeThumbnail(videoId) {
  if (!videoId) {
    return '';
  }

  return `https://i.ytimg.com/vi/${encodeURIComponent(videoId)}/hqdefault.jpg`;
}

/**
 * Renderiza toda a Home.
 */
export function renderHome(data) {
  const kits = data?.kits ?? [];
  const lastKit = data?.last_accessed_kit ?? null;

  renderContinueHero(lastKit);
  renderKitCount(kits.length);
  renderKits(kits);
}

/**
 * Renderiza o último kit acessado.
 *
 * Se não existir último kit,
 * mantém a área escondida.
 */
export function renderContinueHero(kit) {
  const hero = $('#continueHero');

  if (!hero) {
    return;
  }

  if (!kit) {
    hero.style.display = 'none';
    return;
  }

  hero.style.removeProperty('display');

  const cover = youtubeThumbnail(kit.youtube_video_id);

  const heroCover = $('#heroCover');
  const heroTitle = $('#heroTitle');
  const heroDescription = $('#heroDescription');
  const continueButton = $('#continueButton');
  const openPlanButton = $('#openPlanButton');

  if (heroCover) {
    heroCover.style.backgroundImage = cover ? `url("${cover}")` : '';
  }

  if (heroTitle) {
    heroTitle.textContent = kit.title ?? '';
  }

  if (heroDescription) {
    heroDescription.textContent = kit.description_text ?? '';
  }

  if (continueButton) {
    continueButton.dataset.slug = kit.slug ?? '';
  }

  if (openPlanButton) {
    openPlanButton.dataset.slug = kit.slug ?? '';
  }

  /*
   * Ainda não temos progresso real
   * sendo retornado pelo backend.
   */
  const progressCard = hero.querySelector('.hero-progress-card');

  if (progressCard) {
    progressCard.style.display = 'none';
  }
}

/**
 * Renderiza os cards dos kits.
 */
export function renderKits(kits) {
  const grid = $('#kitGrid');

  if (!grid) {
    return;
  }

  if (!Array.isArray(kits) || kits.length === 0) {
    grid.innerHTML = `
      <div class="empty-state">
        Nenhum kit disponível.
      </div>
    `;

    return;
  }

  grid.innerHTML = kits
    .map((kit) => {
      const slug = escapeHtml(kit.slug);

      const title = escapeHtml(kit.title);

      const description = escapeHtml(kit.description_text);

      const cover = youtubeThumbnail(kit.youtube_video_id);

      return `
        <article
          class="kit-card"
          data-slug="${slug}"
          tabindex="0"
          aria-label="Abrir ${title}"
        >

          <div
            class="kit-card-cover"
            ${cover ? `style="background-image:url('${cover}')"` : ''}
          ></div>

          <div class="kit-card-shade"></div>

          <div class="kit-card-content">

            <span class="eyebrow">
              IMMERSION KIT
            </span>

            <h3>
              ${title}
            </h3>

            <p>
              ${description}
            </p>

            <div class="kit-card-meta">

              <span class="meta-chip">
                YouTube
              </span>

            </div>

            <div class="kit-card-footer">

              <div class="kit-progress">

                <div class="kit-progress-line">
                  <i style="width: 0%"></i>
                </div>

                <small>
                  Disponível para estudo
                </small>

              </div>

              <button
                class="open-kit"
                type="button"
                aria-label="Abrir ${title}"
              >
                →
              </button>

            </div>

          </div>

        </article>
      `;
    })
    .join('');
}

/**
 * Atualiza contador de kits disponíveis.
 */
export function renderKitCount(total) {
  const element = $('#statKits');

  if (!element) {
    return;
  }

  element.textContent = String(total ?? 0);
}

/**
 * Estado de carregamento.
 */
export function renderLoading() {
  const grid = $('#kitGrid');

  if (!grid) {
    return;
  }

  grid.innerHTML = `
    <div class="empty-state">
      Carregando kits...
    </div>
  `;
}

/**
 * Estado de erro.
 */
export function renderError(message) {
  const grid = $('#kitGrid');

  if (!grid) {
    return;
  }

  grid.innerHTML = `
    <div class="empty-state">
      ${escapeHtml(message)}
    </div>
  `;
}
