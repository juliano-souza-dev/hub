import { getHomeContent, startKit } from './api.js';

import { renderHome, renderLoading, renderError } from './render.js';

const SIMULATED_USER_ID = 1;

async function initialize() {
  renderLoading();

  try {
    const data = await getHomeContent(SIMULATED_USER_ID);

    renderHome(data);
    bindEvents();
  } catch (error) {
    console.error('Erro ao carregar Home:', error);

    renderError('Não foi possível carregar os conteúdos.');
  }
}

function bindEvents() {
  const kitGrid = document.querySelector('#kitGrid');

  if (!kitGrid) {
    return;
  }

  kitGrid.addEventListener('click', handleKitClick);

  kitGrid.addEventListener('keydown', handleKitKeyboard);
}

async function handleKitClick(event) {
  const card = event.target.closest('.kit-card');

  if (!card) {
    return;
  }

  await openKit(card.dataset.slug);
}

async function handleKitKeyboard(event) {
  if (event.key !== 'Enter' && event.key !== ' ') {
    return;
  }

  const card = event.target.closest('.kit-card');

  if (!card) {
    return;
  }

  event.preventDefault();

  await openKit(card.dataset.slug);
}

async function openKit(slug) {
  if (!slug) {
    return;
  }

  try {
    const kit = await startKit(slug, SIMULATED_USER_ID);

    console.log('Kit iniciado:', kit);

    /*
     * Próximo passo:
     *
     * renderWorkspace(kit);
     * player.load(kit);
     */
  } catch (error) {
    console.error('Erro ao iniciar kit:', error);

    renderError('Não foi possível iniciar o kit.');
  }
}

initialize();
