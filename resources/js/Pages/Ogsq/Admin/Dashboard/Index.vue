<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <!-- Admin User Dashboard (user_type_id = 1) -->
    <div class="row">
      <div class="col-12">
        <Analytics />
      </div>

      <div class="col-lg-12 col-xl-6">
        <CenterDistribution />
      </div>
      <div class="col-lg-12 col-xl-6">
        <TopPerformingCenter />
      </div>
      <div class="col-lg-12 col-xl-6">
        <SkillAreaDistribution />
      </div>
      <div class="col-lg-12 col-xl-6">
        <TopPerformingQualification />
      </div>
    </div>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import FacilitatorsDistribution from "./Partial/SkillAreaDistribution.vue";
// import EnrolmentDistribution from "./Partial/EnrolmentDistribution.vue";
import Analytics from "./Analytics/Analytics.vue";
import CenterDistribution from "./Partial/CenterDistribution.vue";
import TopPerformingCenter from "./Partial/TopPerformingCenter.vue";
import SkillAreaDistribution from "./Partial/SkillAreaDistribution.vue";
import TopPerformingQualification from "./Partial/TopPerformingQualification.vue";

export default {
  components: {
    PageTitle,
    FacilitatorsDistribution,
    // EnrolmentDistribution,
    Analytics,
    CenterDistribution,
    SkillAreaDistribution,
    TopPerformingCenter,
    TopPerformingQualification,
  },
  data: () => ({
    heading: "Dashboard",
    subheading: "Welcome to your dashboard",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
  }),
  methods: {},
  mounted() {},
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.analytics-circle {
  width: 78px;
  border-radius: 50%;
  background: #808080;
  height: 76px;
}

.fixed_height {
  height: 360px;
}

.card-big {
  background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
  .fixed_height {
    height: auto;
  }

  .analytics-circle {
    margin: 0 auto;
  }
}
</style>
