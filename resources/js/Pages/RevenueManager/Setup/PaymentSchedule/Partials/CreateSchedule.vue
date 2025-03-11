<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="CreateRevenue" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
          <h4>{{ error_mssg }}</h4>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="col-md-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.session_id"
                >
                  <option
                    :value="session.id"
                    v-for="(session, i) in sessions"
                    :key="i"
                  >
                    {{ session.session_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Gateway</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.payment_gateway_id"
                >
                  <option
                    :value="gateway.id"
                    v-for="(gateway, i) in gateways"
                    :key="i"
                  >
                    {{ gateway.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Revenue</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.revenue_id"
                >
                  <option
                    :value="revenue.id"
                    v-for="(revenue, i) in revenues"
                    :key="i"
                  >
                    {{ revenue.revenue_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Payment Name</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.payment_name_id"
                >
                  <option
                    :value="payment_name.id"
                    v-for="(payment_name, i) in payment_names"
                    :key="i"
                  >
                    {{ payment_name.name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Amount</span>
                </div>
                <input type="text" class="form-control" v-model="form.amount" />
              </div>
            </div>
            <!-- <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Platform Type</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.platform_type"
                >
                  <option value="">Choose Platform Type</option>
                  <option value="ogsera">OGSERA</option>
                  <option value="ogsq">OGSQ</option>
                </select>
              </div>
            </div> -->
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Save Revenue
        </button>
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: ["my_modal", "data"],
  data() {
    return {
      form: {},
      gateways: {},
      selected: {},
      sch_n: "",
      loading: false,
      filters: {},
      revenues: {},
      payment_names: {},
      sessions: {},
      schools: [],
      error_mssg: "",
      school_programmes: [],
      class_school: [],
      getClassesLoading: false,
    };
  },
  methods: {
    getGateway() {
      let url = this.route("gateway.get");
      axios
        .get(url, this.form)
        .then((res) => {
          this.loading = false;
          this.gateways = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create student");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSessions() {
      var url = this.route("core.structure.calendar.session.index");
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {});
    },
    getAllRevenues() {
      this.loading = true;
      let url = this.route("revenue_manager.setup.revenue.get");

      axios
        .get(url, this.form)
        .then((res) => {
          this.loading = false;
          this.revenues = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Revenue");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getAllPaymentName() {
      this.loading = true;
      let url = this.route("revenue_manager.setup.payment_name.get");

      axios
        .get(url, this.form)
        .then((res) => {
          this.loading = false;
          this.payment_names = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Revenue");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    CreateRevenue() {
      this.loading = true;
      let url = "";
      if (this.form.id) {
        url = this.route("revenue_manager.setup.payment_schedule.update", {
          payment_schedule_id: this.form.id,
        });
      } else {
        url = this.route("revenue_manager.setup.payment_schedule.create");
      }

      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Payment Schedule created Successfully");
          this.$emit("create-schedule");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Gateway");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getDataImg(data) {
      this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("create-schedule");
    },
  },
  mounted() {
    this.form = this.data;
    this.getGateway();
    this.getSessions();
    this.getAllRevenues();
    this.getAllPaymentName();
  },
};
</script>
