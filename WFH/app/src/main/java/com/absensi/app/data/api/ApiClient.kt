package com.absensi.app.data.api

import com.absensi.app.utils.Constants
import com.absensi.app.utils.SessionManager
import okhttp3.Interceptor
import okhttp3.OkHttpClient
import okhttp3.logging.HttpLoggingInterceptor
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import javax.net.ssl.HostnameVerifier
import javax.net.ssl.HttpsURLConnection

object ApiClient {

    fun create(sessionManager: SessionManager): AbsensiApi {
        val logging = HttpLoggingInterceptor()
        logging.level = HttpLoggingInterceptor.Level.BASIC

        val authInterceptor = Interceptor { chain ->
            val original = chain.request()
            val builder = original.newBuilder()

            val token = sessionManager.getToken()
            if (!token.isNullOrEmpty()) {
                builder.header("Authorization", "Bearer $token")
            }

            chain.proceed(builder.build())
        }

        val defaultVerifier = HttpsURLConnection.getDefaultHostnameVerifier()

        val client = OkHttpClient.Builder()
            .addInterceptor(logging)
            .addInterceptor(authInterceptor)
            .hostnameVerifier(HostnameVerifier { hostname, session ->
                if (hostname == "absensi.komera.id") {
                    true
                } else {
                    defaultVerifier.verify(hostname, session)
                }
            })
            .build()

        val retrofit = Retrofit.Builder()
            .baseUrl(Constants.BASE_URL)
            .client(client)
            .addConverterFactory(GsonConverterFactory.create())
            .build()

        return retrofit.create(AbsensiApi::class.java)
    }
}
