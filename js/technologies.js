$(document).ready(function () {
  "use strict";

  const $buttons = $(".tech-filter");
  const $groups = $(".tech-group");
  const $searchInput = $("#tech-search");
  const $emptyState = $("#tech-empty");

  if (!$buttons.length || !$groups.length) {
    return;
  }

  let activeCategory = "all";

  function applyFilters() {
    const query = ($searchInput.val() || "").toString().trim().toLowerCase();
    let visibleGroups = 0;

    $groups.each(function () {
      const $group = $(this);
      const groupId = String($group.data("group") || "");
      const matchesCategory = activeCategory === "all" || groupId === activeCategory;

      let visibleItems = 0;
      const $items = $group.find(".tech-item");

      if (!query) {
        $items.removeClass("d-none");
        visibleItems = $items.length;
      } else {
        $items.each(function () {
          const $item = $(this);
          const text = $item.text().toLowerCase();
          const match = text.indexOf(query) !== -1;
          $item.toggleClass("d-none", !match);
          if (match) {
            visibleItems += 1;
          }
        });
      }

      const showGroup = matchesCategory && visibleItems > 0;
      $group.toggleClass("is-hidden", !showGroup);
      if (showGroup) {
        visibleGroups += 1;
      }
    });

    if ($emptyState.length) {
      $emptyState.toggleClass("d-none", visibleGroups > 0);
    }
  }

  $buttons.on("click", function () {
    const $btn = $(this);
    activeCategory = String($btn.data("tech") || "all");

    $buttons
      .removeClass("active btn-primary")
      .addClass("btn-outline-primary")
      .attr("aria-pressed", "false");

    $btn
      .addClass("active btn-primary")
      .removeClass("btn-outline-primary")
      .attr("aria-pressed", "true");

    applyFilters();
  });

  if ($searchInput.length) {
    $searchInput.on("input", applyFilters);
  }
});