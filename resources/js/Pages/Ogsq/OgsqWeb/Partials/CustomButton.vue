<template>
	<component :is="linkOrButton" :href="resolvedHref" :class="buttonClasses" @click="handleClick">
		<slot>{{ label }}</slot>
		<i v-if="icon" :class="icon" class="ms-2"></i>
	</component>
</template>

<script>
export default {
	data() {
		return {
			localRoute: null // Use this if you need to mutate the route within the component
		}
	},
	watch: {
		route: {
			handler(newValue) {
				this.localRoute = newValue;
			},
			immediate: true
		}
	},
	name: 'CustomButton',
	props: {
		// Button type and styling
		variant: {
			type: String,
			default: 'primary',
			validator: (value) => ['primary', 'success', 'warning', 'light', 'dark', 'custom'].includes(value)
		},
		size: {
			type: String,
			default: 'md',
			validator: (value) => ['sm', 'md', 'lg'].includes(value)
		},
		label: {
			type: String,
			default: ''
		},
		icon: {
			type: String,
			default: ''
		},
		// // Renaming 'to' to 'route' for clarity since we're using Inertia
		// route: {
		// 	type: [String, Object],
		// 	default: null
		// },
		// Removed href from props since it's now handled by computed property
		customClass: {
			type: String,
			default: ''
		}
	},
	computed: {

		linkOrButton() {
			if (this.route) return 'inertia-link'
			if (this.href) return 'a'
			return 'button'
		},


		buttonClasses() {
			const baseClasses = [
				'btn',
				this.variant !== 'custom' ? `btn-${this.variant}` : '',
				this.customClass
			]


			const sizeClasses = {
				'sm': 'btn-sm',
				'md': '',
				'lg': 'btn-lg'
			}


			baseClasses.push(sizeClasses[this.size])

			if (this.variant === 'light') {
				baseClasses.push('text-success')
			}

			return baseClasses.filter(cls => cls).join(' ')
		},

		resolvedHref() {
			if (this.route) {
				if (typeof this.route === 'string') {
					return route(this.route)
				}
				if (typeof this.route === 'object' && this.route.name) {
					return route(this.route.name, this.route.params)
				}
			}
			return '';
		}
	},
	methods: {
		handleClick(event) {
			this.$emit('click', event)
		}
	}
}
</script>

<style scoped>
.btn-custom {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	transition: all 0.3s ease;
}

.btn-custom:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
</style>
