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
                  <span class="input-group-text">Gateway</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control"
                  v-model="form.gateway_id"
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
                  <span class="input-group-text">Revenue Name</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.revenue_name"
                />
              </div>
            </div>
            <!-- <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Public Key</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.public_key" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Private Key</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.private_key" />
                  </div>
              </div>
              <div class="col-md-12 mt-3">
                  <div class="input-group">
                      <div class="input-group-prepend">
                          <span class="input-group-text">Merchant ID</span>
                      </div>
                      <input type="text" class="form-control" v-model="form.merchant_id" />
                  </div>
              </div> -->
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Revenue Code</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.revenue_code"
                />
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
    CreateRevenue() {
      this.loading = true;
      let url = "";
      if (this.form.id) {
        url = this.route("revenue_manager.setup.revenue.update", {
          payment_revenue_id: this.form.id,
        });
      } else {
        url = this.route("revenue_manager.setup.revenue.create");
      }

      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Revenue created Successfully");
          this.$emit("revenue-created");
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
      this.my_modal.hide("create-revenue");
    },
  },
  mounted() {
    this.form = this.data;
    this.getGateway();
  },
};
</script>
