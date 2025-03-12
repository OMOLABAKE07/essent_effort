<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="CreatePaymentName" enctype="multipart/form-data">
      <div class="card-body">
        <div class="alert alert-info shadow-sm" v-if="error_mssg">
          <h4>{{ error_mssg }}</h4>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Payment Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.name" />
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Payment Code</span>
                </div>
                <input type="text" class="form-control" v-model="form.code" />
              </div>
            </div>
            <div class="col-md-12 mt-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Status</span>
                </div>
                <select
                  name=""
                  id=""
                  class="form-control custom-select"
                  v-model="form.status"
                >
                  <option value="">Choose Status</option>
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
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
          Save Payment Name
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
    CreatePaymentName() {
      this.loading = true;
      let url = "";
      if (this.form.id) {
        url = this.route("revenue_manager.setup.payment_name.update", {
          payment_name_id: this.form.id,
        });
      } else {
        url = this.route("revenue_manager.setup.payment_name.create");
      }

      axios
        .post(url, this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("Payment Name created Successfully");
          this.$emit("payment-name-created");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to create Payment Name");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getDataImg(data) {
      this.form.image = data;
    },
    closeMe() {
      this.my_modal.hide("create-payment-name");
    },
  },
  mounted() {
    this.form = this.data;
  },
};
</script>
