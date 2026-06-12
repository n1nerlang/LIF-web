<script>
  let email = '';
  let password = '';
  const submit = async () => {
    const res = await fetch('/php/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password })
    });
    const text = await res.text();
    alert(text);
  };
</script>

<h1>Login</h1>
<label>Email<br><input bind:value={email} /></label>
<label>Password<br><input type="password" bind:value={password} /></label>
<button on:click={submit}>Login</button>
