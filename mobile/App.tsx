import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { StatusBar } from 'expo-status-bar';
import React from 'react';
import { SafeAreaProvider } from 'react-native-safe-area-context';
import { Loading } from './src/components/StateViews';
import { AuthProvider, useAuth } from './src/context/AuthContext';
import DetailScreen from './src/screens/DetailScreen';
import ListScreen from './src/screens/ListScreen';
import LoginScreen from './src/screens/LoginScreen';
import SettingsScreen from './src/screens/SettingsScreen';
import { WARNA } from './src/theme';
import { RootStackParamList } from './src/types';

const Stack = createNativeStackNavigator<RootStackParamList>();

function Navigasi() {
  const { user, booting } = useAuth();

  if (booting) return <Loading teks="Memeriksa sesi..." />;

  return (
    <NavigationContainer>
      <Stack.Navigator screenOptions={{ headerStyle: { backgroundColor: WARNA.primary }, headerTintColor: WARNA.putih }}>
        {user ? (
          // layar yang hanya bisa dibuka setelah login
          <>
            <Stack.Screen name="Daftar" component={ListScreen} options={{ title: 'Permintaan Aplikasi' }} />
            <Stack.Screen
              name="Detail"
              component={DetailScreen}
              options={({ route }) => ({ title: route.params.nomor })}
            />
          </>
        ) : (
          <Stack.Screen name="Login" component={LoginScreen} options={{ headerShown: false }} />
        )}
        <Stack.Screen name="Pengaturan" component={SettingsScreen} options={{ title: 'Pengaturan Server' }} />
      </Stack.Navigator>
    </NavigationContainer>
  );
}

export default function App() {
  return (
    <SafeAreaProvider>
      <AuthProvider>
        <StatusBar style="light" />
        <Navigasi />
      </AuthProvider>
    </SafeAreaProvider>
  );
}
