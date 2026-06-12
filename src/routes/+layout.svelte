<script>
  export let data;
</script>

<nav>
  <a href="/">Home</a> |
  <a href="/docs">Documentation</a> |
  <a href="/projects">Projects</a> |
  <a href="/login">Login</a>
</nav>

<main>
  <slot />
</main>

<style>
  nav { padding: 1rem; background: #111; color: #fff }
  a { color: #9cf; margin-right: .5rem }
  main { padding: 1.5rem }
</style>
