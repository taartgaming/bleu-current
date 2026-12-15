{{-- Shared styles for the personal and business profile pages, based on the Blue Current style guide. --}}
<style>
  /* ============ TOKENS (style guide) ============ */
  :root {
    --brand: #01CBE1;
    --brand-dark: #0089A0;
    --brand-light: #CCF3FF;
    --brand-tint: #F2FCFD;
    --navy: #003B64;
    --ink: #001B3A;
    --text: #001B3A;
    --text-muted: #8A8A8A;
    --text-soft: #555555;
    --border: #EAEAEA;
    --divider: #F2F2F2;
    --surface: #F2F2F2;
    --radius: 12px;
    --container: 880px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: "Inter", Helvetica, Arial, sans-serif;
    color: var(--text);
    background: #FFFFFF;
    -webkit-font-smoothing: antialiased;
  }

  a { color: inherit; text-decoration: none; }
  ul { list-style: none; }

  .container { max-width: var(--container); margin: 0 auto; padding: 0 20px; }

  /* ============ BUTTONS ============ */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 36px;
    padding: 0 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 500;
    white-space: nowrap;
    transition: background .15s, border-color .15s;
  }
  .btn--primary { background: var(--brand); color: var(--ink); font-weight: 600; }
  .btn--primary:hover { background: #00B7CB; }
  .btn--outline { border: 1px solid #E5E5E5; }
  .btn--outline:hover { border-color: var(--brand); }
  .btn--profile { padding-left: 8px; }
  .btn__avatar { width: 20px; height: 20px; border-radius: 50%; object-fit: cover; }

  .link { color: var(--brand-dark); font-size: 14px; font-weight: 500; }
  .link:hover { color: var(--navy); }

  /* ============ LOGO ============ */
  .logo { display: flex; align-items: center; gap: 8px; }
  .logo__mark { display: grid; place-items: center; flex-shrink: 0; }
  .logo__mark > img { grid-area: 1 / 1; }
  .logo__wave { transform: translateY(2px); }
  .logo__text { font-size: 11px; font-weight: 700; line-height: 1.2; letter-spacing: .5px; }

  /* ============ NAV ============ */
  .nav { border-bottom: 1px solid #F0F0F0; }
  .nav__inner { display: flex; align-items: center; justify-content: space-between; height: 80px; gap: 24px; }
  .nav__links { display: flex; gap: 24px; font-size: 14px; color: var(--text-soft); }
  .nav__links a:hover { color: var(--navy); }
  .nav__actions { display: flex; gap: 12px; }

  /* ============ PROFILE ============ */
  .profile { display: flex; align-items: flex-start; gap: 32px; padding: 60px 0 40px; }
  .profile__avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    background: #EAF6FF;
    flex-shrink: 0;
  }
  .profile__info { flex: 1; padding-top: 12px; }
  .profile__title { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }
  .profile__name { font-size: 32px; font-weight: 700; line-height: 1.2; color: var(--navy); }
  .profile__meta { margin-top: 6px; font-size: 14px; color: var(--text-muted); }
  .profile__action { margin-top: 12px; height: 40px; padding: 0 20px; }


  .verified {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 26px;
    padding: 0 10px;
    border-radius: 999px;
    background: var(--brand-light);
    color: var(--navy);
    font-size: 12px;
    font-weight: 600;
  }
  .verified svg { flex-shrink: 0; }

  .badges { display: flex; align-items: center; gap: 4px; margin-top: 16px; }
  .badge img { display: block; width: 26px; height: 26px; }
  .badge--more {
    width: auto;
    height: 24px;
    padding: 0 10px;
    display: grid;
    place-items: center;
    background: var(--brand-light);
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    color: var(--navy);
  }

  /* ============ STATS ============ */
  .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
  .stats--3 { grid-template-columns: repeat(3, 1fr); }
  .stat { border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; }
  .stat__label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--text-muted);
  }
  .stat__value { margin-top: 10px; font-size: 24px; font-weight: 700; }
  /* Highlight card: navy summary card from the style guide. */
  .stat--highlight { background: var(--navy); border-color: var(--navy); color: #fff; }
  .stat--highlight .stat__label { color: var(--brand); }

  /* ============ GOAL ============ */
  .goal {
    margin-top: 16px;
    padding: 24px;
    border: 1px solid var(--brand-light);
    border-radius: var(--radius);
    background: var(--brand-tint);
  }
  .goal__head { display: flex; align-items: baseline; justify-content: space-between; gap: 16px; font-size: 14px; }
  .goal__title { font-weight: 600; color: var(--navy); }
  .goal__amount { font-weight: 600; white-space: nowrap; }
  .goal__amount span { font-weight: 400; color: var(--text-muted); }
  .goal__bar { margin-top: 14px; height: 6px; border-radius: 999px; background: #E6FAFC; overflow: hidden; }
  .goal__fill { height: 100%; border-radius: inherit; background: var(--brand); }

  /* ============ SECTIONS / TABLES ============ */
  .challenges { padding: 56px 0 96px; }
  .section-head { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 24px; }
  .section-head h2 { font-size: 18px; font-weight: 700; color: var(--navy); }

  .table { width: 100%; border-collapse: collapse; font-size: 14px; }
  .table th {
    padding-bottom: 12px;
    border-bottom: 1px solid #E5E5E5;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: var(--text-muted);
    text-align: left;
  }
  .table td {
    padding: 16px 0;
    border-bottom: 1px solid var(--divider);
    vertical-align: top; /* long names become wrapped. */
  }
  .table tbody tr:last-child td { border-bottom: none; }
  .table td:first-child { padding-right: 24px; }

  .col-date { width: 25%; color: var(--text-muted); white-space: nowrap; }
  .col-amount { width: 140px; text-align: right !important; font-weight: 500; white-space: nowrap; }
  th.col-amount { font-weight: 600; }
  .status--done { color: var(--brand-dark); font-weight: 600; }


  /* ============ FOOTER ============ */
  .footer { border-top: 1px solid #F0F0F0; padding: 32px 0 28px; }
  .footer__inner { display: flex; align-items: center; justify-content: space-between; gap: 24px; font-size: 13px; }
  .footer__brand { display: flex; align-items: center; gap: 10px; color: var(--text-muted); }
  .footer__links { display: flex; align-items: center; gap: 24px; color: var(--text-soft); }
  .footer__links a:hover { color: var(--navy); }
  .footer__copy { color: var(--text-muted); }
  .footer__note { margin-top: 40px; font-size: 12px; color: #A3A3A3; }

  /* ============ RESPONSIVE ============ */
  @media (max-width: 900px) {
    .nav__links { display: none; }
    .stats { grid-template-columns: repeat(2, 1fr); }
  }

  @media (max-width: 600px) {
    .nav__actions .btn--primary { display: none; }
    .profile { flex-direction: column; align-items: center; text-align: center; gap: 16px; padding-top: 40px; }
    .profile__info { padding-top: 0; }
    .profile__title { justify-content: center; }
    .badges { justify-content: center; }
    .profile__action { margin-top: 0; }
    .stat { padding: 18px; }
    .stat__value { font-size: 20px; }
    .goal__head { flex-direction: column; gap: 4px; }
    .col-date { display: none; }
    .footer__inner { flex-direction: column; align-items: flex-start; }
    .footer__links { flex-wrap: wrap; gap: 16px; }
  }
</style>
