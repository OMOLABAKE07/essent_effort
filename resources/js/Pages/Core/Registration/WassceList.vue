<template>
  <div class="card">
    <div class="watermark" id="watermark">DIPER</div>

    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <!-- Header content for the first page -->
          <div class="header-content">
            <div class="text-center">
              <img
                src="/assets/web_assets/img/OgunLogo1.jpg"
                alt=""
                style="height: 100px; width: 100px"
              />
            </div>
            <h3 class="text-center">
              MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY
            </h3>
            <p class="text-center">
              DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS
            </p>
            <br />
            <p v-if="data[0]?.school_name" class="text-left">
              SCHOOL NAME: <strong>{{ data[0].school_name }}</strong>
            </p>
            <p v-if="data[0]?.school_code" class="text-left">
              SCHOOL CODE: <strong>{{ data[0].school_code }}</strong>
            </p>
            <p v-if="data[0]?.school_head" class="text-left">
              NAME OF PRINCIPAL: <strong>{{ data[0].school_head }}</strong>
            </p>
            <br />
          </div>
        </div>

        <div class="col-md-12">
          <h4 class="text-center">
            {{ data[0]?.session_name }} WASSCE CLEARANCE FOR SCHOOL CANDIDATES
          </h4>

          <table class="table table-striped table-bordered ">
            <thead class="thead">
              <tr>
                <th>#</th>
                <th>Passport</th>
                <th>LEARNERS ID (LIN)</th>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Other Name</th>
                <th>Sex</th>
                <th
                  v-for="(className, year) in data[0]?.prev_class_session"
                  :key="year"
                >
                  {{ year }}
                </th>

                <th>Remark</th>
              </tr>
            </thead>
            <tbody class="tbody">
              <tr v-for="(d, idx) in data" :key="idx">
                <td>{{ idx + 1 }}</td>
                <td>
                  <img
                    :src="d.image || defaultImage"
                    alt="Resource Not Available"
                    width="40"
                    height="40"
                  />
                </td>
                <td>{{ d.userid }}</td>
                <td>{{ d.lname }}</td>
                <td>{{ d.fname }}</td>
                <td>{{ d.mname }}</td>
                <td>{{ d.sex }}</td>
                <td
                  v-for="(className, year) in d.prev_class_session"
                  :key="year"
                  style="text-align: center"
                >
                  {{ className }}
                </td>
                <td style="text-align: center">
                  {{ d.reg_count < 3 ? "Not Recommended" : "Recommended" }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueElementLoading,
  },
  data() {
    return {
      defaultImage:
        "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyudBxqf1sdD2e3L4nI3nqsMt1_tceOyuZ7A&usqp=CAU",
      data: {},
    };
  },
  methods: {},
  computed: {},
  mounted() {
    // console.log(this.$page?.props?.wassce_data, 8474747479282);
    this.data = this.$page?.props?.wassce_data;
  },
  // layout: (h, page) => h(Main, [page]),
};
</script>

<style>
table,
td,
th,
tr {
  border: 1px solid grey !important;
  border-collapse: collapse !important;
}

#watermark {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 200px;
  font-weight: bold;
  color: rgba(0, 0, 0, 0.1);
  transform: rotate(-30deg);
  pointer-events: none;
  z-index: 0;
  user-select: none;
}

</style>
