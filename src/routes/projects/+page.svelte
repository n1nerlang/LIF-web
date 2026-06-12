<script>
  import ProjectCard from '$lib/ProjectCard.svelte';

  const projects = [
    { id: 'example', title: 'Example Project', description: 'A demo project using lif.' }
  ];
</script>

<h1>Projects</h1>

{#each projects as p}
  <ProjectCard {project}={p} />
{/each}

<p><a href="/projects/new">Create new project</a> (template)</p>
