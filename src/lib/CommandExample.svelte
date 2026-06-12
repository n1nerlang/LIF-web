<script>
  export let cmd = '';
  export let desc = '';

  function copy() {
    if (navigator && navigator.clipboard) {
      navigator.clipboard.writeText(cmd).then(() => {
        // small feedback
        alert('Copied command to clipboard');
      });
    }
  }
</script>

<div class="command-example">
  {#if desc}
    <div class="desc">{desc}</div>
  {/if}
  <pre class="cmd"><code>{cmd}</code></pre>
  <button on:click={copy}>Copy</button>
</div>

<style>
  .command-example { border:1px solid #eee; padding:.75rem; margin:.5rem 0; background:#fafafa }
  .desc { color:#444; margin-bottom:.5rem }
  .cmd { background:#111; color:#9cf; padding:.5rem; overflow:auto }
  button { margin-top:.5rem }
</style>
