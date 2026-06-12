<script>
  export let params;
  let slug = params.slug;
  let content = '';

  if (slug === 'intro') content = `# Introduction\n\nLIF is a Lua-styled npm package.`;
  else if (slug === 'api') content = `# API\n\nUsage examples go here.`;
  else content = `# Not Found`;
</script>

<h1>{slug}</h1>
<pre>{content}</pre>
