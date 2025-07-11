<template>
  <button
    type="button"
    tabindex="0"
    class="dropdown-item"
    v-if="has_permission('core.users.teachers.login_as') || has_permission('core.users.students.login_as')"
    @click="doLoginAs(user)"
  >
    <i class="dropdown-icon lnr-inbox"></i>
    <span>Login in as</span>
  </button>
</template>

<script>
export default {
  
  methods: {
    doLoginAs(user) {
      alert('i am about to login a user')
    },
  },
  mounted(){

  }
}
</script>

<style></style>
