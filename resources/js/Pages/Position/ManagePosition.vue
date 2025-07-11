<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Manage Position &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
           <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('add-position')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add Position</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
        </div>
        
        <!-- <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Manage Positions"
                  triggers="hover focus"
                  :content="'Kindly assign teacher to their respective subject e.g PRY ENGLISH STUDIES - Ajalekoko M then click on save all.'">
        </b-popover> -->
        <div class="card-body">
          <div class="row justify-content-center">
            <b-col lg="12">
                <div class="main-card mb-3 mt-3 card" >
                    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                    <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                            <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                            Manage Position
                        </div>
                    </div>
                    <div class="card-body">
                        <div>
                                <table class="table table-hover">
                                    <thead>
                                        <th>#</th>
                                        <th>Position Name</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(position, index) in positions" :key="index">
                                            <td>{{ index+1 }} </td>
                                            <td>{{position.position_name}}</td>
                                            <td>
                                                <span class="badge" :class="{'badge-primary':position.status == 'active', 'badge-danger' : position.status == 'inactive'}"  >
                                                    {{position.status}}
                                                </span>
                                                </td>
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown
                                                    toggle-class="btn-icon btn-icon-only"
                                                    variant="link"
                                                    right
                                                    >
                                                    <span slot="button-content">
                                                        <font-awesome-icon icon="th" />
                                                    </span>
                                                    <div>
                                                        <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="getCurrent(position); $bvModal.show('edit-position')"
                                                        >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                                        ></i>
                                                        <span>Edit Position</span>
                                                        </button>
                                                    </div>
                                                    <div>
                                                        <button
                                                        type="button"
                                                        tabindex="0"
                                                        class="dropdown-item"
                                                        @click="deletePosition(position)"
                                                        >
                                                        <i
                                                            class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                                        ></i>
                                                        <span>Delete Position</span>
                                                        </button>
                                                    </div>
                                                    </b-dropdown>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                        </div>
                    </div>
                </div>
            </b-col>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
    <!-- Modals -->
    <!-- create Application modal -->
    <b-modal id="add-position" size="md" hide-footer title="Add Position">
      <add-position :my_modal="this.$bvModal" :data="current" @position-created="getAllPosition()" />
    </b-modal>
    <!-- create Application modal -->
    <b-modal id="edit-position" size="md" hide-footer title="Edit Position">
      <edit-position :my_modal="this.$bvModal" :data="current" @position-updated="getAllPosition()" />
    </b-modal>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import AddPosition from './Partials/AddPosition.vue';
import EditPosition from './Partials/EditPosition.vue';



library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading: VueElementLoading,
    AddPosition,
    EditPosition
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Position Allocation",
    subheading: "Allocate Position to Teacher",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,

    my_modal: Object,
    positions : {},
    current : {},
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    getCurrent(param) {
      this.current = param;
    },
    
    getAllPosition(){
        this.loading = true;
        axios
        .get(this.route('position.getPositions'))
        .then((res) => {
          this.positions = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    deletePosition(rec){
        this.loading = true;
        this.$swal({
            icon: "warning",
            title: "Delete " + rec.position_name,
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
            axios.delete(this.route("position.deletePosition", {position_id : rec.id}))
                .then(({ data }) => {
                    this.loading = false;
                    toastr["success"]("operation Successful", "success"); 
                    this.getAllPosition();
                })
                .catch((err) => {
                    this.loading = false;
                    toastr.error("This Position has been Assigned", "success"); 
                });
            } else {
                 toastr.error("This Position has been Assigned", "success"); 
                this.loading = false;
            }
        });
    },
     addPosition(id){
        this.loading = true;
        axios
        .get(this.route('position.addPosition'))
        .then((res) => {
          this.positions = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
     editPosition(){
        this.loading = true;
        axios
        .post(
            this.route('position.editPosition', {position_id : id}),
            {data : this.current}
            )
        .then((res) => {
          this.positions = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted(){
      this.getAllPosition()
  }
};
</script>
<style scoped>
</style>
