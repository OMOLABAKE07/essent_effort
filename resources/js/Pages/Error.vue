<template>
  <div class="row">
    <div class="col-md-12">
      <div class="container text-center col-xsm-12">
        <div class="row">
          <div class="col-md-2"></div>
          <div class="col-md-8">
            <H1 class="error">{{ title }}</H1>
            <img class="err_img w-100" src="/images/error.png" alt="" />
          </div>
        </div>

        <h3 class="wrong">{{ description }}</h3>
        <div class="text-center">
          <a class="btn btn-primary" href="/">Back to Homepage</a>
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
        503: "503: Service Unavailable",
        500: "500: Server Error",
        404: "404: Page Not Found",
        403: "403: Forbidden",
      }[this.status];
    },
    description() {
      return {
        503: "Sorry, we are doing some maintenance. Please check back soon.",
        500: "Whoops, something went wrong on our servers.",
        404: "Sorry, the page you are looking for could not be found.",
        403: "Sorry, you are forbidden from accessing this page.",
      }[this.status];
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
