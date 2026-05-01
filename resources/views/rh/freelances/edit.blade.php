<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier le Freelance') }}
            </h2>
            <a href="{{ route('freelances.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('freelances.update', $freelance) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Nom complet')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $freelance->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <x-input-label for="email" :value="__('Adresse email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $freelance->email)" required autocomplete="email" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <x-input-label for="phone" :value="__('Téléphone')" />
                            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone', $freelance->phone)" autocomplete="tel" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <!-- Specialty -->
                        <div class="mb-4">
                            <x-input-label for="specialty" :value="__('Spécialité')" />
                            <x-text-input id="specialty" class="block mt-1 w-full" type="text" name="specialty" :value="old('specialty', $freelance->specialty)" required autocomplete="specialty" />
                            <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
                        </div>

                        <!-- Hourly Rate -->
                        <div class="mb-4">
                            <x-input-label for="hourly_rate" :value="__('Taux horaire (€)')" />
                            <x-text-input id="hourly_rate" class="block mt-1 w-full" type="number" step="0.01" name="hourly_rate" :value="old('hourly_rate', $freelance->hourly_rate)" required />
                            <x-input-error :messages="$errors->get('hourly_rate')" class="mt-2" />
                        </div>

                        <!-- Contract Start Date -->
                        <div class="mb-4">
                            <x-input-label for="contract_start_date" :value="__('Date de début de contrat')" />
                            <x-text-input id="contract_start_date" class="block mt-1 w-full" type="date" name="contract_start_date" :value="old('contract_start_date', $freelance->contract_start_date->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('contract_start_date')" class="mt-2" />
                        </div>

                        <!-- Contract End Date -->
                        <div class="mb-4">
                            <x-input-label for="contract_end_date" :value="__('Date de fin de contrat (optionnel)')" />
                            <x-text-input id="contract_end_date" class="block mt-1 w-full" type="date" name="contract_end_date" :value="old('contract_end_date', $freelance->contract_end_date ? $freelance->contract_end_date->format('Y-m-d') : '')" />
                            <x-input-error :messages="$errors->get('contract_end_date')" class="mt-2" />
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <x-input-label for="status" :value="__('Statut')" />
                            <select id="status" name="status" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="active" {{ old('status', $freelance->status) == 'active' ? 'selected' : '' }}>Actif</option>
                                <option value="inactive" {{ old('status', $freelance->status) == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                <option value="under_contract" {{ old('status', $freelance->status) == 'under_contract' ? 'selected' : '' }}>Sous contrat</option>
                                <option value="completed" {{ old('status', $freelance->status) == 'completed' ? 'selected' : '' }}>Terminé</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <x-input-label for="notes" :value="__('Notes (optionnel)')" />
                            <textarea id="notes" name="notes" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $freelance->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('freelances.show', $freelance) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-3">
                                Annuler
                            </a>

                            <x-primary-button>
                                {{ __('Mettre à jour le freelance') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Styles spécifiques pour le formulaire d'édition */
        .form-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 4px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 32px;
        }

        .btn-secondary {
            background-color: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.15s ease-in-out;
        }

        .btn-secondary:hover {
            background-color: #e5e7eb;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
            border: 1px solid #3b82f6;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: background-color 0.15s ease-in-out;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }
    </style>
</x-app-layout>