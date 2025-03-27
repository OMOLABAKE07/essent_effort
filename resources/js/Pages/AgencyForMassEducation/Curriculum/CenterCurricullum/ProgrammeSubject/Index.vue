<template>
  <div class="card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div class="card-header mt-2">
      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
        Programme Subjects
      </div>
    </div>
    <div class="card-body">
      <div class="row mb-3" v-if="$page.props.auth.user.user_type_id == 1 || $page.props.auth.user.user_type_id == 15">
        <div class="col-md-12">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Programme</span>
            </div>
            <select class="form-control" v-model="filters.selectedProgramme" @change="loadProgramme">
              <option value="">Select Programme</option>
              <option v-for="programme in programmes" :key="programme.ame_programme_id" :value="programme.ame_programme_id">
                {{ programme.ame_programme_name }}
              </option>
            </select>
          </div>
        </div>
		<div class="col-md-12 alert alert-info  mt-3">
				<strong>NOTE: </strong> Type and select the preferred subjects  here!
			<div class="mt-1" v-if="$page.props.auth.user.user_type_id == 1 || $page.props.auth.user.user_type_id == 15">
				<div class="input-group position-relative">

					<input
					type="text"
					class="form-control"
					v-model="filters.searchQuery"
					placeholder="Type and select here!"
					@input="suggestSubjects"
					@keydown="handleKeydown"
					autocomplete="off"
					/>
					<!-- Suggestions Dropdown -->
					<div v-if="showSuggestions && filteredSuggestions.length" class="suggestions-dropdown bg-success">
					<ul class="list-group">
						<li
						v-for="(suggestion, index) in filteredSuggestions"
						:key="suggestion.subject_id"
						class="list-group-item"
						:class="{ 'active': index === selectedSuggestionIndex }"
						@click="selectSuggestion(suggestion)"
						@mouseover="selectedSuggestionIndex = index"
						>
						{{ suggestion.subject_name }}
						</li>
					</ul>
					</div>
				</div>
			</div>
    	</div>
	</div>
      <div class="row">
        <div class="col-md-12 mb-3">
          <div class="table-responsive-sm">
            <table class="align-middle table table-bordered table-striped table-hover m-2">
              <thead>
                <tr>
                  <th width="10%">S/N</th>
                  <th width="30%">Subject</th>
                  <th width="20%">Status</th>
                  <th width="20%" v-if="$page.props.auth.user.user_type_id == 1 || $page.props.auth.user.user_type_id == 15">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(subj, index) in filteredSubjects" :key="subj.id || subj.subject_id">
                  <td class="text-muted">{{ index + 1 }}</td>
                  <td>{{ subj.subject_name }}</td>
                  <td>
                    <span :class="{
                      'badge badge-success': subj.status?.toLowerCase() === 'active',
                      'badge badge-danger': subj.status?.toLowerCase() === 'inactive'
                    }">
                      {{ subj.status }}
                    </span>
                  </td>
                  <td v-if="$page.props.auth.user.user_type_id == 1 || $page.props.auth.user.user_type_id == 15">
                        <div>

                          <button type="button" class="dropdown-item text-danger" @click="removeSubject(subj.id)">
                            <i class="dropdown-icon lnr-trash"></i>
                          </button>
                        </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="mt-2" v-if="($page.props.auth.user.user_type_id == 1 || $page.props.auth.user.user_type_id == 15) && filteredSubjects.length > 0">
              <button class="btn btn-success" @click="saveAll">Save All</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Edit from './Partials/Edit.vue';
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Edit,
  },
  props: {
    centerType: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      filters: {
        selectedProgramme: '',
        searchQuery: '',
      },
      loading: false,
      programmes: [],
      subjects: [],
      filteredSubjects: [],
      availableSubjects: [],
      currentSubject: null,
      showSuggestions: false,
      filteredSuggestions: [],
      selectedSuggestionIndex: -1,
    };
  },
  methods: {
    async fetchProgrammes() {
      this.loading = true;
      try {
        const response = await axios.get(this.route('ame.programmes'), {
          params: { centerTypeId: this.centerType.center_type_id },
        });
        this.programmes = response.data.data || [];
      } catch (error) {
        toastr.error("Failed to load programmes");
      } finally {
        this.loading = false;
      }
    },
    async fetchAvailableSubjects() {
      this.loading = true;
      try {
        const response = await axios.get(this.route('ame.subjects'), {
          params: { center_type_id: this.centerType.center_type_id },
        });
        const allSubjects = response.data.data || [];
        this.availableSubjects = allSubjects.filter(subject =>
          !this.subjects.some(attached => attached.subject_id === subject.subject_id)
        );
        if (!this.availableSubjects.length) {
          toastr.warning("No available subjects found for this center type");
        }
      } catch (error) {
        toastr.error("Failed to load available subjects");
      } finally {
        this.loading = false;
      }
    },
    async loadProgramme() {
      if (!this.filters.selectedProgramme) {
        this.subjects = [];
        this.filteredSubjects = [];
        this.showSuggestions = false;
        this.filteredSuggestions = [];
        return;
      }
      this.loading = true;
      try {
        const response = await axios.get(this.route('ame.programme_subjects', this.filters.selectedProgramme));
        this.subjects = response.data.data || [];
        this.filterSubjects();
        await this.fetchAvailableSubjects();
      } catch (error) {
        toastr.error("Failed to load programme subjects");
      } finally {
        this.loading = false;
      }
    },
    filterSubjects() {
      let filtered = [...this.subjects];
      if (this.filters.searchQuery && !this.showSuggestions) {
        const query = this.filters.searchQuery.toLowerCase();
        filtered = filtered.filter(subject =>
          subject.subject_name?.toLowerCase().includes(query)
        );
      }
      this.filteredSubjects = filtered;
    },
    suggestSubjects() {
      this.showSuggestions = true;
      const query = this.filters.searchQuery.toLowerCase().trim();
      if (!query) {
        this.filteredSuggestions = [];
        return;
      }
      this.filteredSuggestions = this.availableSubjects.filter(subject =>
        subject.subject_name.toLowerCase().includes(query) &&
        !this.subjects.some(s => s.subject_id === subject.subject_id)
      );
      this.selectedSuggestionIndex = -1;
    },
    selectSuggestion(subject) {
      this.attachSubjectFromSuggestion(subject);
      this.filters.searchQuery = '';
      this.showSuggestions = false;
      this.filteredSuggestions = [];
    },
    attachSubjectFromSuggestion(subject) {
      if (!this.filters.selectedProgramme) {
        toastr.error("Please select a programme first");
        return;
      }
      if (this.subjects.some(s => s.subject_id === subject.subject_id)) {
        toastr.warning("Subject already added");
        return;
      }
      this.subjects.push({
        subject_id: subject.subject_id,
        subject_name: subject.subject_name,
        status: 'Active',
        ame_programme_id: this.filters.selectedProgramme,
      });
      this.filterSubjects();
      toastr.info("Subject selected, click 'Save All' to save your changes");
    },
    handleKeydown(event) {
      if (!this.showSuggestions || !this.filteredSuggestions.length) return;
      switch (event.key) {
        case 'ArrowDown':
          event.preventDefault();
          if (this.selectedSuggestionIndex < this.filteredSuggestions.length - 1) {
            this.selectedSuggestionIndex++;
          }
          break;
        case 'ArrowUp':
          event.preventDefault();
          if (this.selectedSuggestionIndex > 0) {
            this.selectedSuggestionIndex--;
          }
          break;
        case 'Enter':
          event.preventDefault();
          if (this.selectedSuggestionIndex >= 0) {
            this.selectSuggestion(this.filteredSuggestions[this.selectedSuggestionIndex]);
          }
          break;
        case 'Escape':
          this.showSuggestions = false;
          this.filteredSuggestions = [];
          break;
      }
    },
    removeSubject(subjectId) {
      this.$swal({
        icon: "info",
        title: "Are you Sure you want to delete?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, I Dont!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios.delete(this.route('ame.detach_subject', subjectId))
            .then(() => {
              this.subjects = this.subjects.filter(subject => subject.id !== subjectId);
              this.filterSubjects();
              return this.fetchAvailableSubjects();
            })
            .then(() => {
              toastr.success("Subject removed successfully");
            })
            .catch((error) => {
              toastr.error("Failed to remove subject");
            })
            .finally(() => {
              this.loading = false;
            });
        }
      });
    },
    async saveAll() {
      if (!this.subjects.length) {
        toastr.warning("No subjects to save");
        return;
      }
      this.loading = true;
      try {
        const unsavedSubjects = this.subjects.filter(subject => !subject.id);
        if (unsavedSubjects.length) {
          const attachPromises = unsavedSubjects.map(subject =>
            axios.post(this.route('ame.attach_subject'), {
              ame_programme_id: subject.ame_programme_id,
              subject_id: subject.subject_id,
              status: subject.status,
            })
          );
          const responses = await Promise.all(attachPromises);
          responses.forEach((response, index) => {
            const savedSubject = response.data.data;
            const unsavedIndex = this.subjects.findIndex(s => s.subject_id === unsavedSubjects[index].subject_id);
            this.$set(this.subjects, unsavedIndex, savedSubject);
          });
        }
        this.filterSubjects();
        toastr.success("All subjects saved successfully");
        this.$emit('programme-subject-changed');
        eventBus.$emit('reload-analytics');
        await this.fetchAvailableSubjects();
      } catch (error) {
        toastr.error(error.response?.data?.message || "Failed to save subjects");
      } finally {
        this.loading = false;
      }
    },
    addNewSubject(newSubject) {
      if (newSubject.center_type_id === this.centerType.center_type_id &&
          !this.subjects.some(s => s.subject_id === newSubject.subject_id)) {
        this.availableSubjects.push(newSubject);
      }
    },
  },
  mounted() {
    this.fetchProgrammes();
    this.fetchAvailableSubjects();
    document.addEventListener('click', (e) => {
      if (!this.$el.contains(e.target)) {
        this.showSuggestions = false;
        this.filteredSuggestions = [];
      }
    });
  },
};
</script>

<style scoped>
.badge-success {
  background-color: #28a745 !important;
}

.badge-danger {
  background-color: #dc3545 !important;
}

.btn-success {
  background-color: #28a745 !important;
  border-color: #28a745 !important;
}

.table {
  width: 100%;
  margin-bottom: 1rem;
  color: #212529;
}

.table th,
.table td {
  padding: 0.75rem;
  vertical-align: middle;
  border-top: 1px solid #dee2e6;
}

.table thead th {
  vertical-align: bottom;
  border-bottom: 2px solid #dee2e6;
}

.table tbody+tbody {
  border-top: 2px solid #dee2e6;
}

.table-striped tbody tr:nth-of-type(odd) {
  background-color: rgba(0, 0, 0, 0.05);
}

.table-hover tbody tr:hover {
  background-color: rgba(0, 0, 0, 0.075);
}

.input-group-text {
  background-color: #f8f9fa;
  border: 1px solid #ced4da;
}

.form-control {
  border: 1px solid #ced4da;
}

.suggestions-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  width: 100%;
  z-index: 1000;
  max-height: 200px;
  overflow-y: auto;
  background-color: #fff;
  border: 1px solid #ced4da;
  border-top: none;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.list-group {
  margin: 0;
  padding: 0;
}

.list-group-item {
  padding: 8px 12px;
  cursor: pointer;
  border: none;
  border-bottom: 1px solid #eee;
}

.list-group-item:hover,
.list-group-item.active {
  background-color: #28a745

;
}

.list-group-item:last-child {
  border-bottom: none;
}
</style>
