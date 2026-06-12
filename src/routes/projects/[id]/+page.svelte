<script>
  export let params;
  let id = params.id;
  // In a real app load data from an API; here we stub.
  let project = { id, title: 'Project ' + id, description: 'Description for ' + id };
</script>

<h1>{project.title}</h1>
<p>{project.description}</p>

<pre>Template for project pages. Use this as base for new projects.</pre>
