// Autocomplétion pour la barre de recherche du header
class SearchAutocomplete {
    constructor(inputSelector, dropdownSelector, apiEndpoint) {
        this.input = document.querySelector(inputSelector);
        this.dropdown = document.querySelector(dropdownSelector);
        this.apiEndpoint = apiEndpoint;
        this.debounceTimer = null;
        this.minChars = 1;

        if (this.input) {
            this.input.addEventListener('input', (e) => this.handleInput(e));
            this.input.addEventListener('blur', () => this.closeDropdown());
            this.input.addEventListener('focus', () => {
                if (this.input.value.length >= this.minChars) {
                    this.showDropdown();
                }
            });
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.search-bar') && !e.target.closest('.homepage-search')) {
                    this.closeDropdown();
                }
            });
        }
    }

    handleInput(e) {
        const value = e.target.value.trim();

        clearTimeout(this.debounceTimer);

        if (value.length < this.minChars) {
            this.closeDropdown();
            return;
        }

        // Délai avant de faire l'appel AJAX
        this.debounceTimer = setTimeout(() => {
            this.fetchSuggestions(value);
        }, 300);
    }

    fetchSuggestions(search) {
        fetch(`${this.apiEndpoint}?search=${encodeURIComponent(search)}`)
            .then(response => response.json())
            .then(data => {
                this.renderSuggestions(data);
                this.showDropdown();
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.closeDropdown();
            });
    }

    renderSuggestions(data) {
        const { startsWith, contains } = data;

        if (startsWith.length === 0 && contains.length === 0) {
            this.dropdown.innerHTML = '<div style="padding: 15px; text-align: center; color: #999;">Aucun résultat trouvé</div>';
            return;
        }

        let html = '<ul class="suggestions-list">';

        // Ajouter les résultats qui commencent par la recherche
        if (startsWith.length > 0) {
            startsWith.forEach(pokemon => {
                html += `
                    <li class="suggestion-item">
                        <a href="element.php?id=${pokemon.id}">
                            <div>
                                <span class="pokemon-name">${this.escapeHtml(pokemon.name)}</span>
                                <span class="pokemon-type">${this.escapeHtml(pokemon.type)}</span>
                            </div>
                        </a>
                    </li>
                `;
            });

            // Ajouter un séparateur si des résultats contiennent la recherche
            if (contains.length > 0) {
                html += '<li class="separator">Autres résultats</li>';
            }
        }

        // Ajouter les résultats qui contiennent la recherche
        if (contains.length > 0) {
            contains.forEach(pokemon => {
                html += `
                    <li class="suggestion-item">
                        <a href="element.php?id=${pokemon.id}">
                            <div>
                                <span class="pokemon-name">${this.escapeHtml(pokemon.name)}</span>
                                <span class="pokemon-type">${this.escapeHtml(pokemon.type)}</span>
                            </div>
                        </a>
                    </li>
                `;
            });
        }

        html += '</ul>';
        this.dropdown.innerHTML = html;
    }

    showDropdown() {
        this.dropdown.classList.add('show');
    }

    closeDropdown() {
        this.dropdown.classList.remove('show');
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}

// Initialiser l'autocomplétion au chargement du DOM
document.addEventListener('DOMContentLoaded', function () {
    // Autocomplétion pour le header
    new SearchAutocomplete('.search-bar input', '.suggestions-dropdown', 'api-autocomplete.php');

    // Autocomplétion pour la page d'accueil (si elle existe)
    const homepageSearchInput = document.querySelector('.homepage-search input');
    if (homepageSearchInput) {
        new SearchAutocomplete('.homepage-search input', '.homepage-suggestions-dropdown', 'api-autocomplete.php');

        // Gestion du submit du formulaire de recherche
        homepageSearchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const searchTerm = homepageSearchInput.value.trim();
                if (searchTerm) {
                    window.location.href = `recherche.php?search=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
    }

    // Gestion du submit pour le header
    const headerSearchInput = document.querySelector('.search-bar input');
    if (headerSearchInput) {
        headerSearchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const searchTerm = headerSearchInput.value.trim();
                if (searchTerm) {
                    window.location.href = `recherche.php?search=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
    }
});
