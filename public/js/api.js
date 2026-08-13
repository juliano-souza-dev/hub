const API_URL = '../api';

async function request(endpoint, options = {}) {
  const response = await fetch(`${API_URL}${endpoint}`, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...options.headers,
    },
  });

  const result = await response.json();

  if (!response.ok || !result.ok) {
    throw new Error(result.error ?? 'Erro ao comunicar com a API.');
  }

  return result.data;
}

export function getHomeContent(userId) {
  return request(`/content?user_id=${encodeURIComponent(userId)}`);
}
export function startKit(slug, userId) {
  return request('/content/start', {
    method: 'POST',

    headers: {
      'Content-Type': 'application/json',
    },

    body: JSON.stringify({
      slug,
      user_id: userId,
    }),
  });
}
