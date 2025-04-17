<template>
  <div class="row">
    <div class="col-md-12">
      <div class="container text-center col-xsm-12">
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <H1 class="error">403: Forbidden</H1>
            <img class="err_img w-100" src="/images/error.png" alt="" />
          </div>
        </div>

        <h3 class="wrong">This School is currently inactive</h3>
        <div class="text-center">
          <button
            class="btn btn-primary"
            @click="logout"
            as="button"
            type="button"
          >
            Log Out
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
  
  <script>
// import Main from "@/Layout/Wrappers/baseLayout";
export default {
  props: {
    status: Number,
  },
  //   layout: (h, page) => h(Main, [page]),
  computed: {
    title() {
      return {
        403: "403: Forbidden",
      }[this.status];
    },
    description() {
      return {
        403: "This School is currently inactive",
      }[this.status];
    },
  },
  methods: {
    logout() {
      axios
        .post("/logout")
        .then((res) => {
          window.location.href = "/";
        })
        .catch((error) => {
          window.location.href = "/login";
        });
    },
  },
};
</script>
  
  <style>
.fas {
  font-size: 70px;
  color: #277b3b;
}
.error,
.wrong {
  color: #277b3b;
}
.err_img {
  height: 450px !important;
  border-radius: 7%;
}
</style>
  