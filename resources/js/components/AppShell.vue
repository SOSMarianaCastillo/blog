<template>
  <div class="app-shell">
    <header class="app-header">
      <slot name="header"></slot>
    </header>
    <main class="app-main">
      <slot></slot>
    </main>
  </div>
  
</template>

<script>
export default {
  name: 'AppShell'
}
</script>

<style scoped>
.app-header{
  padding: 12px 16px;
  border-bottom: 1px solid #eee;
}
.app-main{
  padding: 16px;
}
</style>


