<script>
  export let project;
</script>

<article class="card">
  <h3>{project.title}</h3>
  <p>{project.description}</p>
  <a href={`/projects/${project.id}`}>Open</a>
</article>

<style>
  .card { border: 1px solid #ddd; padding: .75rem; margin: .5rem 0 }
</style>
