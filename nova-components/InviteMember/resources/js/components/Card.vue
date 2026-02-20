<template>
  <div class="carder flex justify-end">
    <a class="invite-member" href="#" onclick="event.preventDefault(); Nova.visit('/resources/team-members/new', { openInModal: true })" >Invite member</a>
  </div>
</template>

<script>
export default {
  props: [
    'card',
  ],

  mounted() {
    //
  },
}
</script>

<style scoped>
.invite-member {
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  background-color: #D41F79;
  border-radius: 8px;
  padding: 10px 16px 10px 16px;
  width: 128px;
  height: 44px;
}

.invite-member:hover {
  background-color: #c5126b;
}
</style>