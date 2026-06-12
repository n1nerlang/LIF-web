<script>
  let title = '';
  let description = '';
  const submit = () => {
    alert('Project created (stub): ' + title);
  };
</script>

<h1>New Project (Template)</h1>
<label>Title<br><input bind:value={title}></label>
<label>Description<br><textarea bind:value={description}></textarea></label>
<button on:click={submit}>Create</button>
