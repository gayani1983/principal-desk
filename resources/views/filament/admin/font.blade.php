<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  :root {
    /* ===== CHOOSE ONE THEME ===== */

    /* ✅ Light GREEN */
    --app-bg: #E8F5E9;         /* page background */
    --app-heading: #14532d;    /* dark green for headings */

    /* ✅ Light BLUE */
    --app-bg: #E6F0FF;
    --app-heading: #0c4a6e;


    --app-font: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    --card-radius: 14px;
  }

  html, body, .fi-body {
    background: var(--app-bg);
    font-family: var(--app-font);
  }

  h1, h2, h3, h4, .fi-header-heading, .fi-section-header h2 {
    color: var(--app-heading);
  }

  /* Subtle polish */
  .fi-card, .fi-section, .fi-wi-widget {
    border-radius: var(--card-radius);
    box-shadow: 0 8px 24px rgba(16, 38, 28, 0.06);
  }
</style>
