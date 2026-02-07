

import org.elasticsearch.action.index.IndexResponse;
import org.elasticsearch.client.Client;
import org.elasticsearch.common.settings.Settings;
import org.elasticsearch.common.transport.InetSocketTransportAddress;
import org.elasticsearch.common.xcontent.XContentBuilder;
import org.elasticsearch.common.xcontent.XContentFactory;
import org.elasticsearch.common.xcontent.XContentType;
import org.elasticsearch.transport.client.PreBuiltTransportClient;

import java.io.IOException;
import java.net.InetAddress;
import java.net.UnknownHostException;
import java.util.HashMap;
import java.util.Map;

public class ElasticseachInsert {
    
	public static void main(String[] args)
	{
        insertAsJsonBuilder();
    }

    public static void insertMap()
    {
        Map<String,Object> data = new HashMap<>();
        data.put("name","iPhoneX");
        data.put("category","Mobiles");
        data.put("description","Apple Mobiles");
        IndexResponse response = getClient().prepareIndex("otp", "items","3")
                .setSource(data).get();
    }

    public static void insertJson() 
    {
    	String jsonObject = "{\"name\":\"Lenovo\","
    			+"\"category\":\"Laptop\","
                +"\"description\":\"Lenovo Laptops\"}";
        IndexResponse response = getClient().prepareIndex("otp", "items","1")
                .setSource(jsonObject, XContentType.JSON).get();
    }

    public static void insertAsJsonBuilder()
    {
    	XContentBuilder builder = XContentFactory.jsonBuilder()
    			.startObject()
    			.field("name", "Spring in Action")
    			.field("category", "Books")
    			.field("description", "Spring Books")
    			.endObject();
    	IndexResponse response = getClient().prepareIndex("otp", "items","4")
    			.setSource(builder).get();
   }

   public static Client getClient()
   {
	   Client client = new PreBuiltTransportClient(
       Settings.builder().put("client.transport.sniff", true)
       			.put("cluster.name","elasticsearch").build())
			   .addTransportAddress(new InetSocketTransportAddress(InetAddress.getByName("localhost"), 9300));
        return client;
    }
}