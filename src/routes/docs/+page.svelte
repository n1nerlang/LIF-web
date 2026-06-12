<script>
  import CommandExample from '$lib/CommandExample.svelte';

  const docs = [
    { id: 'intro', title: 'Introduction', excerpt: 'Overview of LIF and usage.' },
    { id: 'api', title: 'API', excerpt: 'API reference and examples.' }
  ];

  // Example commands you can send to Gemini backend
  const commands = [
    { cmd: 'lif install @user/user-programname', desc: 'Install a user-published program via the Gemini backend.' },
    { cmd: 'lif run @user/user-programname', desc: 'Run the installed program.' },
    { cmd: 'lif uninstall @user/user-programname', desc: 'Remove an installed program.' }
  ];
</script>

<h1>Documentation</h1>

<section>
  <h2>Gemini Commands</h2>
  <p>Use these commands with your backend AI (Gemini). Copy and run in the environment that communicates with your backend.</p>
  {#each commands as c}
    <CommandExample cmd={c.cmd} desc={c.desc} />
  {/each}
</section>

{#each docs as d}
  <article>
    <h2><a href={`/docs/${d.id}`}>{d.title}</a></h2>
    <p>{d.excerpt}</p>
  </article>
{/each}
