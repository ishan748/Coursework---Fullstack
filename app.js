document.addEventListener("DOMContentLoaded", function () {

    const searchBox = document.getElementById("searchBox");
    const results = document.getElementById("results");
    const spinner = document.getElementById("spinner");

    if (!searchBox || !results || !spinner) {
        return;
    }

    let timer;
    let controller;

    searchBox.addEventListener("input", function () {

        clearTimeout(timer);

        if (controller) {
            controller.abort();
        }

        timer = setTimeout(searchGames, 300);

    });

    async function searchGames() {

        const keyword = searchBox.value.trim();

        controller = new AbortController();

        const currentController = controller;

        spinner.style.display = "block";
        results.replaceChildren();

        try {

            const response = await fetch(
                "ajax.php?search=" + encodeURIComponent(keyword),
                {
                    signal: currentController.signal,
                    cache: "no-store"
                }
            );

            if (response.status === 401) {
                window.location.href = "login-form.php";
                return;
            }

            if (!response.ok) {
                throw new Error("Search failed.");
            }

            const games = await response.json();

            if (currentController.signal.aborted) {
                return;
            }

            if (!Array.isArray(games)) {
                throw new Error("Invalid server response.");
            }

            if (games.length === 0) {

                const message = document.createElement("p");

                message.className = "text-muted";
                message.textContent = "No matching games found.";

                results.appendChild(message);

                return;
            }

            games.forEach(function (game) {

                const card = document.createElement("div");

                card.className = "card shadow-sm mb-2";

                const body = document.createElement("div");

                body.className = "card-body";

                const title = document.createElement("h5");

                title.textContent = game.game_name;

                const description = document.createElement("p");

                description.textContent = game.game_description;

                const details = document.createElement("p");

                details.textContent =
                    "Release Date: " + game.released_date +
                    " | Rating: " + game.rating + "/10";

                const link = document.createElement("a");

                link.className = "btn btn-primary btn-sm";

                link.textContent = "View Game";

                link.href = "game-details.php?id=" +
                    encodeURIComponent(game.game_id);

                body.appendChild(title);
                body.appendChild(description);
                body.appendChild(details);
                body.appendChild(link);

                card.appendChild(body);

                results.appendChild(card);

            });

        } catch (error) {

            if (error.name !== "AbortError") {

                const message = document.createElement("p");

                message.className = "text-danger";
                message.textContent = "Unable to search games.";

                results.replaceChildren(message);

            }

        } finally {

            if (controller === currentController) {
                spinner.style.display = "none";
            }

        }

    }

});